<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Este script solo se puede ejecutar desde la línea de comandos.');
}

require_once __DIR__ . '/conexion.php';

$cuentas = [
    ['Administrador de prueba', 'admin', 'Admin2026!', 'admin'],
    ['Usuario de prueba', 'usuario', 'Usuario2026!', 'usuario'],
];

$verificar = $pdo->prepare('SELECT id FROM usuarios WHERE usuario = :usuario');
$insertar = $pdo->prepare('INSERT INTO usuarios (nombre, usuario, password_hash, rol, activo) VALUES (:nombre, :usuario, :password_hash, :rol, 1)');

foreach ($cuentas as [$nombre, $usuario, $contrasena, $rol]) {
    $verificar->execute([':usuario' => $usuario]);

    if ($verificar->fetchColumn() !== false) {
        fwrite(STDOUT, "La cuenta {$usuario} ya existe; no se modificó.\n");
        continue;
    }

    $insertar->execute([
        ':nombre' => $nombre,
        ':usuario' => $usuario,
        ':password_hash' => password_hash($contrasena, PASSWORD_DEFAULT),
        ':rol' => $rol,
    ]);
    fwrite(STDOUT, "Cuenta {$usuario} creada.\n");
}
