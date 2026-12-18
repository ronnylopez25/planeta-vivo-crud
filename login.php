<?php
declare(strict_types=1);

require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/funciones.php';

if (usuario_actual() !== null) {
    header('Location: index.php?vista=inicio');
    exit;
}

$errores = [];
$usuario = '';
$tipoAcceso = 'usuario';
$mensaje = $_SESSION['mensaje'] ?? null;
unset($_SESSION['mensaje']);

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verificar_token_csrf();
    $usuario = is_string($_POST['usuario'] ?? null) ? trim($_POST['usuario']) : '';
    $contrasena = $_POST['contrasena'] ?? null;
    $tipoAcceso = $_POST['tipo_acceso'] ?? 'usuario';

    try {
        if (!is_string($tipoAcceso) || !in_array($tipoAcceso, ['usuario', 'admin'], true)) {
            registrar_acceso($usuario, 'usuario', 'login_fallido');
            throw new InvalidArgumentException('Seleccione un tipo de acceso válido.');
        }
        if ($usuario === '' || !is_string($contrasena) || $contrasena === '') {
            registrar_acceso($usuario, $tipoAcceso, 'login_fallido');
            throw new InvalidArgumentException('Usuario o contraseña incorrectos.');
        }

        $stmt = $pdo->prepare('SELECT id, password_hash, activo, rol FROM usuarios WHERE usuario = :usuario');
        $stmt->execute([':usuario' => $usuario]);
        $cuenta = $stmt->fetch();

        if ($cuenta === false || (int) $cuenta['activo'] !== 1 || !password_verify($contrasena, $cuenta['password_hash'])) {
            registrar_acceso($usuario, $tipoAcceso, 'login_fallido');
            throw new InvalidArgumentException('Usuario o contraseña incorrectos.');
        }

        if ($cuenta['rol'] !== $tipoAcceso) {
            registrar_acceso($usuario, $tipoAcceso, 'login_fallido', (int) $cuenta['id'], (string) $cuenta['rol']);
            throw new InvalidArgumentException('Las credenciales no corresponden al tipo de acceso seleccionado.');
        }

        registrar_acceso($usuario, $tipoAcceso, 'login_exitoso', (int) $cuenta['id'], (string) $cuenta['rol']);
        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = (int) $cuenta['id'];
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['mensaje'] = 'Sesión iniciada correctamente.';
        header('Location: index.php?vista=inicio');
        exit;
    } catch (InvalidArgumentException $error) {
        $errores[] = $error->getMessage();
    } catch (PDOException $error) {
        error_log('Error al iniciar sesión: ' . $error->getMessage());
        $errores[] = 'No se pudo iniciar sesión. Inténtelo de nuevo más tarde.';
    } catch (RuntimeException $error) {
        error_log('Error al registrar auditoría de acceso: ' . $error->getMessage());
        $errores[] = 'No se pudo registrar el acceso en la bitácora. Inténtelo de nuevo más tarde.';
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión | Planeta Vivo</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="auth-layout">
<header class="auth-topbar">
    <a class="brand" href="index.php"><svg viewBox="0 0 40 40" aria-hidden="true"><path d="M20 3C10 3 4 9 4 19c0 10 7 17 17 17 9 0 15-6 15-16 0-5-2-10-6-14-3-2-6-3-10-3Zm-2 28c-6-2-9-7-8-13 5 0 9 2 11 6 1-7 5-12 11-14-1 10-5 17-14 21Z"/></svg><span>Planeta Vivo<small>Pequeñas acciones, gran impacto</small></span></a>
    <a class="topbar-home" href="index.php">Inicio</a>
    <a class="button button-secondary" href="registro.php">Crear cuenta</a>
</header>
<main class="auth-main page-container">
    <section class="auth-story">
        <span class="pill"><span class="pill-dot"></span>Comunidad Planeta Vivo</span>
        <h1>Accede a Planeta Vivo.</h1>
        <p class="lead">Vuelve a tu espacio de consulta y encuentra nuevas maneras de cuidar nuestras áreas verdes.</p>
        <figure class="image-placeholder auth-image">
            <svg viewBox="0 0 520 310" role="img" aria-label="Paisaje comunitario en formato wireframe"><rect x="1" y="1" width="518" height="308" rx="14" fill="none" stroke="currentColor" stroke-dasharray="7 7"/><circle cx="395" cy="76" r="31" fill="none" stroke="currentColor" stroke-width="2"/><path d="m44 236 114-109 76 72 79-93 158 130M42 260h438m-332-24v-57m-20 0 20-30 20 30m-20-30v-22m145 109v-77m-27 17 27-44 27 44m-27-44v-21" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <figcaption>Juntos, cada acción cuenta</figcaption>
        </figure>
        <div class="social-proof"><div class="avatar-stack"><span class="avatar">L</span><span class="avatar">M</span><span class="avatar">S</span></div><p><strong>Una comunidad que crece</strong><br>Personas unidas por espacios más verdes.</p></div>
    </section>
    <section class="auth-form-card">
        <span class="eyebrow">Tu cuenta</span>
        <h2>Iniciar sesión</h2>
        <p class="muted">Ingresa tus credenciales para continuar.</p>
        <?php if (is_string($mensaje)): ?><p class="alert alert-success" role="status"><?= escapar($mensaje) ?></p><?php endif; ?>
        <?php if (($_GET['auditoria'] ?? '') === 'error'): ?><p class="alert alert-error" role="alert">La sesión se cerró, pero el cierre no pudo guardarse en la bitácora.</p><?php endif; ?>
        <?php foreach ($errores as $error): ?><p class="alert alert-error" role="alert"><?= escapar($error) ?></p><?php endforeach; ?>
        <form class="form-stack" method="post" action="login.php">
            <input type="hidden" name="csrf_token" value="<?= escapar(token_csrf()) ?>">
            <fieldset class="access-picker">
                <legend>Tipo de acceso</legend>
                <label class="access-option"><input type="radio" name="tipo_acceso" value="usuario"<?= $tipoAcceso === 'usuario' ? ' checked' : '' ?>><span>Usuario</span></label>
                <label class="access-option"><input type="radio" name="tipo_acceso" value="admin"<?= $tipoAcceso === 'admin' ? ' checked' : '' ?>><span>Administrador</span></label>
            </fieldset>
            <div class="field"><label for="usuario">Nombre de usuario</label><input type="text" id="usuario" name="usuario" maxlength="50" value="<?= escapar($usuario) ?>" autocomplete="username" required></div>
            <div class="field"><label for="contrasena">Contraseña</label><input type="password" id="contrasena" name="contrasena" autocomplete="current-password" required></div>
            <button class="button button-primary button-wide" type="submit">Entrar <span aria-hidden="true">→</span></button>
        </form>
        <p class="auth-switch">¿Aún no tienes una cuenta? <a href="registro.php">Crear una cuenta</a></p>
    </section>
</main>
<?php mostrar_pie(true); ?>
</body>
</html>
