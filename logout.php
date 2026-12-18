<?php
declare(strict_types=1);

require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/funciones.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Método no permitido.');
}

verificar_token_csrf();
$usuario = usuario_actual();
$falloAuditoria = false;
if ($usuario !== null) {
    try {
        registrar_acceso((string) $usuario['usuario'], (string) $usuario['rol'], 'logout', (int) $usuario['id'], (string) $usuario['rol']);
    } catch (RuntimeException $error) {
        error_log('No se pudo registrar el cierre de sesión: ' . $error->getMessage());
        $falloAuditoria = true;
    }
}
$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $parametros = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        [
            'expires' => time() - 42000,
            'path' => $parametros['path'],
            'domain' => $parametros['domain'],
            'secure' => $parametros['secure'],
            'httponly' => $parametros['httponly'],
            'samesite' => $parametros['samesite'] ?? 'Lax',
        ]
    );
}

session_destroy();
header('Location: login.php' . ($falloAuditoria ? '?auditoria=error' : ''));
exit;
