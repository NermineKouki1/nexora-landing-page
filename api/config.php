<?php
declare(strict_types=1);

function jsonResponse(int $statusCode, array $payload): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function databaseConnection(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = 'localhost';
    $database = 'nexora_db';
    $username = 'root';
    $password = '';
    $charset = 'utf8mb4';
    $dsn = "mysql:host={$host};dbname={$database};charset={$charset}";

    try {
        $pdo = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $exception) {
        error_log('Nexora database connection failed: ' . $exception->getMessage());
        jsonResponse(500, [
            'success' => false,
            'message' => 'Le service est momentanément indisponible.',
        ]);
    }

    return $pdo;
}

$mailConfig = [
    'recipient' => 'nerminekouki11@gmail.com',
    'from' => 'nerminekouki11@gmail.com',
    'subject_prefix' => '[Nexora] Nouveau message',
];
