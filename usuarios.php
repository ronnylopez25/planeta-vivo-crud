<?php
declare(strict_types=1);

require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/funciones.php';

requerir_admin();
$usuarioLogueado = usuario_actual();
$errores = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verificar_token_csrf();
    $accion = $_POST['accion'] ?? '';

    try {
        $pdo->beginTransaction();

        if ($accion === 'crear') {
            $nombre = validar_nombre_persona($_POST['nombre'] ?? null);
            $usuario = validar_nombre_usuario($_POST['usuario'] ?? null);
            $contrasena = validar_contrasena($_POST['contrasena'] ?? null);
            $rol = $_POST['rol'] ?? null;
            if (!is_string($rol) || !in_array($rol, ['admin', 'usuario'], true)) {
                throw new InvalidArgumentException('El rol seleccionado no es válido.');
            }

            $stmt = $pdo->prepare('INSERT INTO usuarios (nombre, usuario, password_hash, rol) VALUES (:nombre, :usuario, :password_hash, :rol)');
            $stmt->execute([
                ':nombre' => $nombre,
                ':usuario' => $usuario,
                ':password_hash' => password_hash($contrasena, PASSWORD_DEFAULT),
                ':rol' => $rol,
            ]);
            $id = (int) $pdo->lastInsertId();
            registrar_accion('CREAR', 'usuarios', $id, 'Creó la cuenta ' . $usuario . ' con rol ' . $rol . '.');
            $_SESSION['mensaje'] = 'Usuario creado correctamente.';
        } elseif ($accion === 'actualizar') {
            $id = obtener_id($_POST['id'] ?? null);
            $nombre = validar_nombre_persona($_POST['nombre'] ?? null);
            $usuario = validar_nombre_usuario($_POST['usuario'] ?? null);
            $rol = $_POST['rol'] ?? null;
            $activo = $_POST['activo'] ?? null;
            if (!is_string($rol) || !in_array($rol, ['admin', 'usuario'], true) || !is_string($activo) || !in_array($activo, ['0', '1'], true)) {
                throw new InvalidArgumentException('El rol o el estado seleccionado no es válido.');
            }
            if ($id === (int) $usuarioLogueado['id'] && ($rol !== 'admin' || $activo !== '1')) {
                throw new InvalidArgumentException('No puede quitarse su propio rol de administrador ni desactivar su cuenta.');
            }

            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE rol = 'admin' AND activo = 1 ORDER BY id FOR UPDATE");
            $stmt->execute();
            $administradoresActivos = $stmt->fetchAll();

            $stmt = $pdo->prepare('SELECT nombre, usuario, rol, activo FROM usuarios WHERE id = :id FOR UPDATE');
            $stmt->execute([':id' => $id]);
            $cuenta = $stmt->fetch();
            if ($cuenta === false) {
                throw new InvalidArgumentException('El usuario solicitado no existe.');
            }
            if ($cuenta['rol'] === 'admin' && (int) $cuenta['activo'] === 1 && ($rol !== 'admin' || $activo !== '1')) {
                if (count($administradoresActivos) <= 1) {
                    throw new InvalidArgumentException('Debe permanecer al menos un administrador activo.');
                }
            }

            $stmt = $pdo->prepare('UPDATE usuarios SET nombre = :nombre, usuario = :usuario, rol = :rol, activo = :activo WHERE id = :id');
            $stmt->execute([':nombre' => $nombre, ':usuario' => $usuario, ':rol' => $rol, ':activo' => (int) $activo, ':id' => $id]);
            $cambiosPerfil = [];
            foreach (['nombre' => $nombre, 'usuario' => $usuario] as $campo => $nuevoValor) {
                if ($cuenta[$campo] !== $nuevoValor) {
                    $cambiosPerfil[$campo] = ['antes' => $cuenta[$campo], 'después' => $nuevoValor];
                }
            }
            if ($cambiosPerfil !== []) {
                registrar_accion('EDITAR', 'usuarios', $id, 'Actualizó datos de ' . $cuenta['usuario'] . ': ' . json_encode($cambiosPerfil, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE));
            }
            if ($cuenta['rol'] !== $rol) {
                registrar_accion('CAMBIO_ROL', 'usuarios', $id, 'Cambió el rol de ' . $cuenta['usuario'] . ' de ' . $cuenta['rol'] . ' a ' . $rol . '.');
            }
            if ((int) $cuenta['activo'] !== (int) $activo) {
                registrar_accion('CAMBIO_ESTADO', 'usuarios', $id, 'Cambió la cuenta ' . $cuenta['usuario'] . ' a ' . ($activo === '1' ? 'activa' : 'inactiva') . '.');
            }
            $_SESSION['mensaje'] = 'Usuario actualizado correctamente.';
        } elseif ($accion === 'restablecer') {
            $id = obtener_id($_POST['id'] ?? null);
            $contrasena = validar_contrasena($_POST['contrasena'] ?? null);
            $stmt = $pdo->prepare('SELECT usuario FROM usuarios WHERE id = :id');
            $stmt->execute([':id' => $id]);
            $cuenta = $stmt->fetch();
            if ($cuenta === false) {
                throw new InvalidArgumentException('El usuario solicitado no existe.');
            }
            $stmt = $pdo->prepare('UPDATE usuarios SET password_hash = :password_hash WHERE id = :id');
            $stmt->execute([':password_hash' => password_hash($contrasena, PASSWORD_DEFAULT), ':id' => $id]);
            registrar_accion('RESET_PASSWORD', 'usuarios', $id, 'Restableció la contraseña de ' . $cuenta['usuario'] . '.');
            $_SESSION['mensaje'] = 'Contraseña restablecida correctamente.';
        } elseif ($accion === 'eliminar') {
            $id = obtener_id($_POST['id'] ?? null);
            if ($id === (int) $usuarioLogueado['id']) {
                throw new InvalidArgumentException('No puede eliminar su propia cuenta.');
            }

            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE rol = 'admin' AND activo = 1 ORDER BY id FOR UPDATE");
            $stmt->execute();
            $administradoresActivos = $stmt->fetchAll();

            $stmt = $pdo->prepare('SELECT usuario, rol, activo FROM usuarios WHERE id = :id FOR UPDATE');
            $stmt->execute([':id' => $id]);
            $cuenta = $stmt->fetch();
            if ($cuenta === false) {
                throw new InvalidArgumentException('El usuario solicitado no existe.');
            }
            if ($cuenta['rol'] === 'admin' && (int) $cuenta['activo'] === 1) {
                if (count($administradoresActivos) <= 1) {
                    throw new InvalidArgumentException('Debe permanecer al menos un administrador activo.');
                }
            }

            registrar_accion('ELIMINAR', 'usuarios', $id, 'Eliminó la cuenta ' . $cuenta['usuario'] . '.');
            $stmt = $pdo->prepare('DELETE FROM usuarios WHERE id = :id');
            $stmt->execute([':id' => $id]);
            $_SESSION['mensaje'] = 'Usuario eliminado correctamente.';
        } else {
            throw new InvalidArgumentException('La acción solicitada no es válida.');
        }

        $pdo->commit();
        header('Location: usuarios.php');
        exit;
    } catch (InvalidArgumentException $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $errores[] = $error->getMessage();
    } catch (PDOException $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($error->getCode() === '23000') {
            $errores[] = 'Ese nombre de usuario ya está registrado.';
        } else {
            error_log('Error al gestionar usuarios: ' . $error->getMessage());
            $errores[] = 'No se pudo completar la operación. Inténtelo de nuevo más tarde.';
        }
    } catch (RuntimeException $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Error al registrar auditoría de usuarios: ' . $error->getMessage());
        $errores[] = 'No se pudo registrar el cambio en la bitácora. No se guardaron los cambios.';
    }
}

$stmt = $pdo->prepare(
    'SELECT id, nombre, usuario, rol, activo, creado_en FROM usuarios ORDER BY id'
);
$stmt->execute();
$usuarios = $stmt->fetchAll();
$ultimoAcceso = [];
$errorLecturaAuditoria = null;
try {
    foreach (leer_eventos_auditoria() as $evento) {
        if (($evento['tipo'] ?? '') === 'acceso' && ($evento['evento'] ?? '') === 'login_exitoso' && isset($evento['usuario_id'])) {
            $idAcceso = (int) $evento['usuario_id'];
            if (!isset($ultimoAcceso[$idAcceso]) || $evento['fecha_hora'] > $ultimoAcceso[$idAcceso]) {
                $ultimoAcceso[$idAcceso] = (string) $evento['fecha_hora'];
            }
        }
    }
} catch (RuntimeException $error) {
    error_log('Error al leer último acceso de usuarios: ' . $error->getMessage());
    $errorLecturaAuditoria = 'No se pudo consultar la fecha del último acceso.';
}
$mensaje = $_SESSION['mensaje'] ?? null;
unset($_SESSION['mensaje']);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administrar usuarios | Planeta Vivo</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<?php mostrar_navegacion('usuarios'); ?>
<main>
    <div class="page-container">
        <section class="page-heading"><div><p class="eyebrow">Administración</p><h1>Gestión de usuarios</h1><p class="muted">Administra cuentas, permisos y estado de acceso.</p></div></section>
        <?php if (is_string($mensaje)): ?><p class="alert alert-success" role="status"><?= escapar($mensaje) ?></p><?php endif; ?>
        <?php if (is_string($errorLecturaAuditoria)): ?><p class="alert alert-error" role="alert"><?= escapar($errorLecturaAuditoria) ?></p><?php endif; ?>
        <?php foreach ($errores as $error): ?><p class="alert alert-error" role="alert"><?= escapar($error) ?></p><?php endforeach; ?>

        <section class="panel">
            <h2>Crear usuario</h2>
            <form class="form-grid" method="post" action="usuarios.php">
                <input type="hidden" name="csrf_token" value="<?= escapar(token_csrf()) ?>">
                <input type="hidden" name="accion" value="crear">
                <div class="field"><label for="nombre">Nombre</label><input type="text" id="nombre" name="nombre" maxlength="100" required></div>
                <div class="field"><label for="usuario">Usuario</label><input type="text" id="usuario" name="usuario" minlength="3" maxlength="50" pattern="[A-Za-z0-9._-]+" required></div>
                <div class="field"><label for="contrasena">Contraseña (mínimo 8 caracteres)</label><input type="password" id="contrasena" name="contrasena" minlength="8" required></div>
                <div class="field"><label for="rol_nuevo">Rol</label><select id="rol_nuevo" name="rol" required><option value="usuario">Usuario</option><option value="admin">Administrador</option></select></div>
                <div class="form-actions"><button class="button button-primary" type="submit">Crear usuario</button></div>
            </form>
        </section>

        <section class="panel">
            <div class="section-heading"><div><h2>Usuarios registrados</h2><p class="muted">El último acceso corresponde al inicio de sesión exitoso más reciente.</p></div></div>
            <?php if ($usuarios === []): ?>
                <p class="empty-state">No hay usuarios registrados.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead><tr><th>ID</th><th>Cuenta y permisos</th><th>Último acceso</th><th>Creada</th><th>Restablecer contraseña</th><th>Eliminar</th></tr></thead>
                        <tbody>
                        <?php foreach ($usuarios as $cuenta): ?>
                            <tr>
                                <td><?= (int) $cuenta['id'] ?></td>
                                <td>
                                    <form class="user-edit-form" method="post" action="usuarios.php">
                                        <input type="hidden" name="csrf_token" value="<?= escapar(token_csrf()) ?>">
                                        <input type="hidden" name="accion" value="actualizar">
                                        <input type="hidden" name="id" value="<?= (int) $cuenta['id'] ?>">
                                        <label class="sr-only" for="nombre_<?= (int) $cuenta['id'] ?>">Nombre</label>
                                        <input id="nombre_<?= (int) $cuenta['id'] ?>" name="nombre" value="<?= escapar((string) $cuenta['nombre']) ?>" maxlength="100" required>
                                        <label class="sr-only" for="usuario_<?= (int) $cuenta['id'] ?>">Usuario</label>
                                        <input id="usuario_<?= (int) $cuenta['id'] ?>" name="usuario" value="<?= escapar((string) $cuenta['usuario']) ?>" minlength="3" maxlength="50" pattern="[A-Za-z0-9._-]+" required>
                                        <label class="sr-only" for="rol_<?= (int) $cuenta['id'] ?>">Rol</label>
                                        <select id="rol_<?= (int) $cuenta['id'] ?>" name="rol">
                                            <option value="usuario"<?= $cuenta['rol'] === 'usuario' ? ' selected' : '' ?>>Usuario</option>
                                            <option value="admin"<?= $cuenta['rol'] === 'admin' ? ' selected' : '' ?>>Administrador</option>
                                        </select>
                                        <label class="sr-only" for="activo_<?= (int) $cuenta['id'] ?>">Estado</label>
                                        <select id="activo_<?= (int) $cuenta['id'] ?>" name="activo">
                                            <option value="1"<?= (int) $cuenta['activo'] === 1 ? ' selected' : '' ?>>Activo</option>
                                            <option value="0"<?= (int) $cuenta['activo'] === 0 ? ' selected' : '' ?>>Inactivo</option>
                                        </select>
                                        <button class="button button-small button-secondary" type="submit">Guardar</button>
                                    </form>
                                </td>
                                <td><?= escapar((string) ($ultimoAcceso[(int) $cuenta['id']] ?? 'Sin accesos')) ?></td>
                                <td><?= escapar((string) $cuenta['creado_en']) ?></td>
                                <td>
                                    <form class="reset-form" method="post" action="usuarios.php">
                                        <input type="hidden" name="csrf_token" value="<?= escapar(token_csrf()) ?>">
                                        <input type="hidden" name="accion" value="restablecer">
                                        <input type="hidden" name="id" value="<?= (int) $cuenta['id'] ?>">
                                        <label class="sr-only" for="password_<?= (int) $cuenta['id'] ?>">Nueva contraseña</label>
                                        <input id="password_<?= (int) $cuenta['id'] ?>" type="password" name="contrasena" minlength="8" placeholder="Nueva contraseña" required>
                                        <button class="button button-small button-secondary" type="submit">Restablecer</button>
                                    </form>
                                </td>
                                <td>
                                    <?php if ((int) $cuenta['id'] !== (int) $usuarioLogueado['id']): ?>
                                        <form method="post" action="usuarios.php">
                                            <input type="hidden" name="csrf_token" value="<?= escapar(token_csrf()) ?>">
                                            <input type="hidden" name="accion" value="eliminar">
                                            <input type="hidden" name="id" value="<?= (int) $cuenta['id'] ?>">
                                            <button class="button button-small button-danger" type="submit">Eliminar</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="badge badge-neutral">Cuenta actual</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>
<?php mostrar_pie(); ?>
</body>
</html>
