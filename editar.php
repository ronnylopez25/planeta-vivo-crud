<?php
declare(strict_types=1);

require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/funciones.php';

requerir_admin();
[$tabla, $entidad] = obtener_tabla($entidades, $_REQUEST['tabla'] ?? null);
$id = obtener_id($_REQUEST['id'] ?? null);
$errores = [];
$sql = 'SELECT * FROM ' . $tabla . ' WHERE ' . $entidad['id'] . ' = :id';
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$registro = $stmt->fetch();

if ($registro === false) {
    http_response_code(404);
    exit('El registro solicitado no existe.');
}

$valores = $registro;

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verificar_token_csrf();
    $valores = array_merge($registro, $_POST);

    try {
        $datos = procesar_campos($entidad, $_POST, true);

        if ($datos === []) {
            throw new InvalidArgumentException('No se recibieron campos para actualizar.');
        }

        $asignaciones = [];
        $parametros = [':id' => $id];
        foreach ($datos as $columna => $valor) {
            $asignaciones[] = $columna . ' = :' . $columna;
            $parametros[':' . $columna] = $valor;
        }

        $sql = 'UPDATE ' . $tabla . ' SET ' . implode(', ', $asignaciones) . ' WHERE ' . $entidad['id'] . ' = :id';
        $stmt = $pdo->prepare($sql);
        $pdo->beginTransaction();
        $stmt->execute($parametros);
        $auditoria = $datos;
        unset($auditoria['password_hash']);
        registrar_accion('EDITAR', $tabla, $id, 'Actualizó registro: ' . json_encode($auditoria, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE));
        $pdo->commit();

        $_SESSION['mensaje'] = 'Registro actualizado correctamente.';
        header('Location: index.php?tabla=' . rawurlencode($tabla));
        exit;
    } catch (InvalidArgumentException $error) {
        $errores[] = $error->getMessage();
    } catch (PDOException $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Error al actualizar registro en ' . $tabla . ': ' . $error->getMessage());
        $errores[] = 'No se pudo actualizar el registro. Verifique que los datos no estén duplicados y que las relaciones sean válidas.';
    } catch (RuntimeException $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Error al registrar auditoría de edición: ' . $error->getMessage());
        $errores[] = 'No se pudo registrar el cambio en la bitácora. La edición no se guardó.';
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar registro | Planeta Vivo</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<?php mostrar_navegacion($tabla); ?>
<main>
    <div class="form-card">
    <p class="eyebrow">Edición</p>
    <h1>Editar registro: <?= escapar($entidad['plural']) ?></h1>
    <?php foreach ($errores as $error): ?>
        <p class="alert alert-error" role="alert"><?= escapar($error) ?></p>
    <?php endforeach; ?>
    <form class="form-stack" method="post" action="editar.php">
        <input type="hidden" name="csrf_token" value="<?= escapar(token_csrf()) ?>">
        <input type="hidden" name="tabla" value="<?= escapar($tabla) ?>">
        <input type="hidden" name="id" value="<?= $id ?>">
        <?php foreach ($entidad['fields'] as $columna => $campo): ?>
            <?php mostrar_campo($pdo, $columna, $campo, $valores[$columna] ?? '', true); ?>
        <?php endforeach; ?>
        <div class="form-actions"><button class="button button-primary" type="submit">Guardar cambios</button>
        <a class="button button-quiet" href="index.php?tabla=<?= escapar($tabla) ?>">Cancelar</a></div>
    </form>
    </div>
</main>
<?php mostrar_pie(); ?>
</body>
</html>
