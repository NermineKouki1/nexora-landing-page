<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    jsonResponse(405, ['success' => false, 'message' => 'Méthode non autorisée.']);
}

$payload = file_get_contents('php://input');
try {
    $data = json_decode($payload === false ? '' : $payload, true, 512, JSON_THROW_ON_ERROR);
} catch (JsonException $exception) {
    jsonResponse(400, ['success' => false, 'message' => 'Le corps JSON est invalide.']);
}

$buttonName = is_array($data) && is_string($data['button_name'] ?? null)
    ? trim($data['button_name'])
    : '';
$allowedButtons = [
    'Démarrer un projet',
    'Découvrir nos services',
    'Réserver mon audit',
    'Envoyer le message',
];

if ($buttonName === '' || strlen($buttonName) > 100 || !in_array($buttonName, $allowedButtons, true)) {
    jsonResponse(422, [
        'success' => false,
        'message' => 'Le nom du bouton est invalide.',
    ]);
}

$pdo = databaseConnection();
try {
    $statement = $pdo->prepare(
        'INSERT INTO button_clicks (button_name, click_count, last_clicked_at)
         VALUES (:name, 1, NOW())
         ON DUPLICATE KEY UPDATE click_count = click_count + 1, last_clicked_at = NOW()'
    );
    $statement->execute([':name' => $buttonName]);

    $countStatement = $pdo->prepare('SELECT click_count FROM button_clicks WHERE button_name = :name');
    $countStatement->execute([':name' => $buttonName]);
    $clickCount = (int) $countStatement->fetchColumn();
} catch (PDOException $exception) {
    error_log('Nexora click tracking failed: ' . $exception->getMessage());
    jsonResponse(500, [
        'success' => false,
        'message' => 'Le suivi des clics est momentanément indisponible.',
    ]);
}

jsonResponse(200, [
    'success' => true,
    'button_name' => $buttonName,
    'click_count' => $clickCount,
]);
