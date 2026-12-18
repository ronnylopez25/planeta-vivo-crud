<?php
declare(strict_types=1);

$https = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
session_set_cookie_params([
    'httponly' => true,
    'secure' => $https,
    'samesite' => 'Lax',
]);
session_start();
date_default_timezone_set('America/Caracas');

$host = getenv('DB_HOST') ?: '127.0.0.1';
$nombreBaseDatos = 'gestion_areas_verdes';
$usuario = getenv('DB_USER') ?: 'root';
$contrasena = getenv('DB_PASSWORD') ?: '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$nombreBaseDatos};charset=utf8mb4",
        $usuario,
        $contrasena,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
    $pdo->exec("SET time_zone = '-04:00'");
} catch (PDOException $error) {
    error_log('Error de conexión PDO: ' . $error->getMessage());
    http_response_code(500);
    exit('No se pudo conectar con la base de datos. Revise la configuración del servidor.');
}
