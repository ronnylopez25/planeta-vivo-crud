<?php
declare(strict_types=1);

require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/funciones.php';

requerir_admin();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Método no permitido.');
}

verificar_token_csrf();
[$tabla, $entidad] = obtener_tabla($entidades, $_POST['tabla'] ?? null);
$id = obtener_id($_POST['id'] ?? null);

try {
    $pdo->beginTransaction();
    $buscar = $pdo->prepare('SELECT * FROM ' . $tabla . ' WHERE ' . $entidad['id'] . ' = :id');
    $buscar->execute([':id' => $id]);
    $registro = $buscar->fetch();
    if ($registro === false) {
        $pdo->rollBack();
        http_response_code(404);
        exit('El registro solicitado no existe.');
    }

    $sql = 'DELETE FROM ' . $tabla . ' WHERE ' . $entidad['id'] . ' = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);

    unset($registro['password_hash']);
    registrar_accion('ELIMINAR', $tabla, $id, 'Eliminó registro: ' . json_encode($registro, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE));
    $pdo->commit();

    $_SESSION['mensaje'] = 'Registro eliminado correctamente.';
    header('Location: index.php?tabla=' . rawurlencode($tabla));
    exit;
} catch (PDOException $error) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Error al eliminar registro en ' . $tabla . ': ' . $error->getMessage());
    http_response_code(409);
    exit('No se pudo eliminar el registro. Puede estar relacionado con otros datos.');
} catch (RuntimeException $error) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Error al registrar auditoría de eliminación: ' . $error->getMessage());
    http_response_code(500);
    exit('No se pudo registrar el cambio en la bitácora; no se eliminó el registro.');
}
