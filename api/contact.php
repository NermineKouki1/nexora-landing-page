<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    jsonResponse(405, ['success' => false, 'message' => 'Méthode non autorisée.']);
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$honeypot = $_POST['website'] ?? '';
if (!is_string($honeypot) || trim($honeypot) !== '') {
    http_response_code(204);
    exit;
}

function postString(string $name): string
{
    $value = $_POST[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

function textLength(string $value): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }

    $length = preg_match_all('/./us', $value);
    return $length === false ? 0 : $length;
}

$name = postString('nom');
$email = postString('email');
$phone = postString('telephone');
$subject = postString('sujet');
$message = postString('message');
$consent = $_POST['consent'] ?? null;
$errors = [];
$allowedSubjects = ['web', 'mobile', 'ia', 'autre'];

if ($name === '') {
    $errors['nom'] = 'Veuillez saisir votre nom.';
} elseif (textLength($name) < 3 || textLength($name) > 100) {
    $errors['nom'] = 'Le nom doit contenir entre 3 et 100 caractères.';
} elseif (preg_match("/^[\\p{L}\\s'’-]+$/u", $name) !== 1) {
    $errors['nom'] = "Utilisez uniquement des lettres, espaces, apostrophes ou traits d'union.";
}

if ($email === '') {
    $errors['email'] = 'Veuillez saisir votre adresse e-mail.';
} elseif (textLength($email) > 150 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errors['email'] = 'Veuillez saisir une adresse e-mail valide.';
}

if ($phone !== '' && (strlen($phone) > 20 || preg_match('/^(\\+216|00216)?[2-579]\\d{7}$/', $phone) !== 1)) {
    $errors['telephone'] = 'Saisissez un numéro tunisien valide de 8 chiffres, avec l’indicatif +216 ou 00216 facultatif.';
}

if (!in_array($subject, $allowedSubjects, true)) {
    $errors['sujet'] = 'Veuillez sélectionner un sujet valide.';
}

$messageLength = textLength($message);
if ($messageLength < 20 || $messageLength > 500) {
    $errors['message'] = 'Le message doit contenir entre 20 et 500 caractères.';
}

if (!is_string($consent) || !in_array($consent, ['on', '1'], true)) {
    $errors['consent'] = 'Votre accord est nécessaire pour envoyer le formulaire.';
}

if ($errors !== []) {
    jsonResponse(422, [
        'success' => false,
        'message' => 'Veuillez corriger les erreurs.',
        'errors' => $errors,
    ]);
}

$lastSubmission = $_SESSION['last_contact_submission'] ?? 0;
if (is_int($lastSubmission) && time() - $lastSubmission < 30) {
    jsonResponse(429, [
        'success' => false,
        'message' => 'Veuillez patienter 30 secondes avant de renvoyer un message.',
    ]);
}

$pdo = databaseConnection();
try {
    $statement = $pdo->prepare(
        'INSERT INTO messages (nom, email, telephone, sujet, message, ip_address)
         VALUES (:nom, :email, :telephone, :sujet, :message, :ip_address)'
    );
    $statement->execute([
        ':nom' => $name,
        ':email' => $email,
        ':telephone' => $phone !== '' ? $phone : null,
        ':sujet' => $subject,
        ':message' => $message,
        ':ip_address' => filter_var($_SERVER['REMOTE_ADDR'] ?? '', FILTER_VALIDATE_IP) ?: null,
    ]);
    $messageId = (int) $pdo->lastInsertId();
} catch (PDOException $exception) {
    error_log('Nexora contact insert failed: ' . $exception->getMessage());
    jsonResponse(500, [
        'success' => false,
        'message' => 'Votre message n’a pas pu être enregistré. Veuillez réessayer plus tard.',
    ]);
}

$_SESSION['last_contact_submission'] = time();
$subjectLine = '=?UTF-8?B?' . base64_encode($mailConfig['subject_prefix']) . '?=';
$headers = implode("\r\n", [
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'From: Nexora <' . $mailConfig['from'] . '>',
]);
$body = "Un nouveau message a été reçu via le formulaire Nexora.\n"
    . "Nom : {$name}\nE-mail : {$email}\nTéléphone : " . ($phone !== '' ? $phone : 'Non renseigné')
    . "\nSujet : {$subject}\n\nMessage :\n{$message}\n";

$mailSent = false;
try {
    $mailSent = @mail($mailConfig['recipient'], $subjectLine, $body, $headers);
} catch (Throwable $exception) {
    error_log('Nexora mail notification failed: ' . $exception->getMessage());
}

$mailLogLine = sprintf(
    "[%s] message_id=%d mail=%s\n",
    date('Y-m-d H:i:s'),
    $messageId,
    $mailSent ? 'sent' : 'not_sent'
);
if (file_put_contents(__DIR__ . '/mail.log', $mailLogLine, FILE_APPEND | LOCK_EX) === false) {
    error_log('Nexora could not write api/mail.log.');
}

jsonResponse(200, [
    'success' => true,
    'message' => "Merci {$name} ! Votre message a bien été enregistré et transmis à notre équipe.",
]);
