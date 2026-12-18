<?php
declare(strict_types=1);

require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/funciones.php';

requerir_admin();
[$tabla, $entidad] = obtener_tabla($entidades, $_REQUEST['tabla'] ?? null);
$errores = [];
$valores = $_POST;

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verificar_token_csrf();

    try {
        $datos = procesar_campos($entidad, $_POST, false);

        if ($datos === []) {
            throw new InvalidArgumentException('Debe completar los campos del formulario.');
        }

        $columnas = array_keys($datos);
        $marcadores = array_map(static fn(string $columna): string => ':' . $columna, $columnas);
        $sql = 'INSERT INTO ' . $tabla . ' (' . implode(', ', $columnas) . ') VALUES (' . implode(', ', $marcadores) . ')';
        $stmt = $pdo->prepare($sql);
        $parametros = [];
        foreach ($datos as $columna => $valor) {
            $parametros[':' . $columna] = $valor;
        }
        $pdo->beginTransaction();
        $stmt->execute($parametros);
        $registroId = (int) $pdo->lastInsertId();
        unset($datos['password_hash']);
        registrar_accion('CREAR', $tabla, $registroId, 'Creó registro: ' . json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE));
        $pdo->commit();

        $_SESSION['mensaje'] = 'Registro creado correctamente.';
        header('Location: index.php?tabla=' . rawurlencode($tabla));
        exit;
    } catch (InvalidArgumentException $error) {
        $errores[] = $error->getMessage();
    } catch (PDOException $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Error al crear registro en ' . $tabla . ': ' . $error->getMessage());
        $errores[] = 'No se pudo crear el registro. Verifique que los datos no estén duplicados y que las relaciones sean válidas.';
    } catch (RuntimeException $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Error al registrar auditoría de creación: ' . $error->getMessage());
        $errores[] = 'No se pudo registrar el cambio en la bitácora. El registro no se guardó.';
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crear registro | Planeta Vivo</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<?php mostrar_navegacion($tabla); ?>
<main>
    <div class="form-card">
    <p class="eyebrow">Nuevo registro</p>
    <h1>Crear registro: <?= escapar($entidad['plural']) ?></h1>
    <?php foreach ($errores as $error): ?>
        <p class="alert alert-error" role="alert"><?= escapar($error) ?></p>
    <?php endforeach; ?>
    <form class="form-stack" method="post" action="crear.php">
        <input type="hidden" name="csrf_token" value="<?= escapar(token_csrf()) ?>">
        <input type="hidden" name="tabla" value="<?= escapar($tabla) ?>">
        <?php foreach ($entidad['fields'] as $columna => $campo): ?>
            <?php mostrar_campo($pdo, $columna, $campo, $valores[$columna] ?? '', false); ?>
        <?php endforeach; ?>
        <div class="form-actions"><button class="button button-primary" type="submit">Guardar</button>
        <a class="button button-quiet" href="index.php?tabla=<?= escapar($tabla) ?>">Cancelar</a></div>
    </form>
    </div>
</main>
<?php mostrar_pie(); ?>
</body>
</html>
