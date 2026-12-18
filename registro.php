<?php
declare(strict_types=1);

require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/funciones.php';

if (usuario_actual() !== null) {
    header('Location: index.php?vista=inicio');
    exit;
}

$errores = [];
$nombre = '';
$apellidos = '';
$usuario = '';
$terminosAceptados = false;

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verificar_token_csrf();
    $nombre = is_string($_POST['nombre'] ?? null) ? trim($_POST['nombre']) : '';
    $apellidos = is_string($_POST['apellidos'] ?? null) ? trim($_POST['apellidos']) : '';
    $usuario = is_string($_POST['usuario'] ?? null) ? trim($_POST['usuario']) : '';
    $terminosAceptados = ($_POST['terminos'] ?? '') === '1';

    try {
        $nombreValidado = validar_nombre_persona($_POST['nombre'] ?? null);
        $apellidosValidados = validar_nombre_persona($_POST['apellidos'] ?? null);
        $nombreCompleto = validar_nombre_persona($nombreValidado . ' ' . $apellidosValidados);
        $usuarioValidado = validar_nombre_usuario($_POST['usuario'] ?? null);
        $contrasena = validar_contrasena($_POST['contrasena'] ?? null);
        $confirmacion = $_POST['confirmar_contrasena'] ?? null;
        if (!is_string($confirmacion) || !hash_equals($contrasena, $confirmacion)) {
            throw new InvalidArgumentException('Las contraseñas no coinciden.');
        }
        if (!$terminosAceptados) {
            throw new InvalidArgumentException('Debe aceptar los términos para crear la cuenta.');
        }

        $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, usuario, password_hash, rol) VALUES (:nombre, :usuario, :password_hash, 'usuario')");
        $stmt->execute([
            ':nombre' => $nombreCompleto,
            ':usuario' => $usuarioValidado,
            ':password_hash' => password_hash($contrasena, PASSWORD_DEFAULT),
        ]);

        $_SESSION['mensaje'] = 'Cuenta creada correctamente. Ya puede iniciar sesión.';
        header('Location: login.php');
        exit;
    } catch (InvalidArgumentException $error) {
        $errores[] = $error->getMessage();
    } catch (PDOException $error) {
        if ($error->getCode() === '23000') {
            $errores[] = 'Ese nombre de usuario ya está registrado.';
        } else {
            error_log('Error al registrar usuario: ' . $error->getMessage());
            $errores[] = 'No se pudo crear la cuenta. Inténtelo de nuevo más tarde.';
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crear cuenta | Planeta Vivo</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="auth-layout">
<header class="auth-topbar">
    <a class="brand" href="index.php"><svg viewBox="0 0 40 40" aria-hidden="true"><path d="M20 3C10 3 4 9 4 19c0 10 7 17 17 17 9 0 15-6 15-16 0-5-2-10-6-14-3-2-6-3-10-3Zm-2 28c-6-2-9-7-8-13 5 0 9 2 11 6 1-7 5-12 11-14-1 10-5 17-14 21Z"/></svg><span>Planeta Vivo<small>Pequeñas acciones, gran impacto</small></span></a>
    <a class="topbar-home" href="index.php">Inicio</a>
    <a class="button button-secondary" href="login.php">Iniciar sesión</a>
</header>
<main class="auth-main page-container">
    <section class="auth-story">
        <span class="pill"><span class="pill-dot"></span>Comunidad Planeta Vivo</span>
        <h1>El cambio empieza contigo.</h1>
        <p class="lead">Crea tu cuenta para explorar el sistema, compartir el cuidado de las áreas verdes y participar en tu comunidad.</p>
        <figure class="image-placeholder auth-image">
            <svg viewBox="0 0 520 310" role="img" aria-label="Paisaje comunitario en formato wireframe"><rect x="1" y="1" width="518" height="308" rx="14" fill="none" stroke="currentColor" stroke-dasharray="7 7"/><circle cx="395" cy="76" r="31" fill="none" stroke="currentColor" stroke-width="2"/><path d="m44 236 114-109 76 72 79-93 158 130M42 260h438m-332-24v-57m-20 0 20-30 20 30m-20-30v-22m145 109v-77m-27 17 27-44 27 44m-27-44v-21" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <figcaption>Juntos, cada acción cuenta</figcaption>
        </figure>
        <div class="social-proof"><div class="avatar-stack"><span class="avatar">L</span><span class="avatar">M</span><span class="avatar">S</span></div><p><strong>Un espacio para participar</strong><br>Ideas prácticas para cuidar lo que compartimos.</p></div>
    </section>
    <section class="auth-form-card">
        <span class="eyebrow">Únete a la comunidad</span>
        <h2>Crea tu cuenta</h2>
        <p class="muted">Los campos marcados con * son obligatorios.</p>
        <?php foreach ($errores as $error): ?><p class="alert alert-error" role="alert"><?= escapar($error) ?></p><?php endforeach; ?>
        <form class="form-stack" method="post" action="registro.php">
            <input type="hidden" name="csrf_token" value="<?= escapar(token_csrf()) ?>">
            <div class="form-grid">
                <div class="field"><label for="nombre">Nombre *</label><input type="text" id="nombre" name="nombre" maxlength="50" value="<?= escapar($nombre) ?>" autocomplete="given-name" required></div>
                <div class="field"><label for="apellidos">Apellidos *</label><input type="text" id="apellidos" name="apellidos" maxlength="50" value="<?= escapar($apellidos) ?>" autocomplete="family-name" required></div>
            </div>
            <div class="field"><label for="usuario">Nombre de usuario *</label><input type="text" id="usuario" name="usuario" minlength="3" maxlength="50" pattern="[A-Za-z0-9._-]+" value="<?= escapar($usuario) ?>" autocomplete="username" required></div>
            <div class="form-grid">
                <div class="field"><label for="contrasena">Contraseña *</label><input type="password" id="contrasena" name="contrasena" minlength="8" autocomplete="new-password" required></div>
                <div class="field"><label for="confirmar_contrasena">Confirmar contraseña *</label><input type="password" id="confirmar_contrasena" name="confirmar_contrasena" minlength="8" autocomplete="new-password" required></div>
            </div>
            <label class="check-option"><input type="checkbox" name="terminos" value="1"<?= $terminosAceptados ? ' checked' : '' ?> required><span>Acepto los términos y condiciones para crear mi cuenta. *</span></label>
            <label class="check-option"><input type="checkbox" name="novedades" value="1"><span>Quiero recibir novedades (opcional; no se guarda en la base actual).</span></label>
            <button class="button button-primary button-wide" type="submit">Crear mi cuenta <span aria-hidden="true">→</span></button>
        </form>
        <p class="auth-switch">¿Ya tienes una cuenta? <a href="login.php">Inicia sesión</a></p>
    </section>
</main>
<?php mostrar_pie(true); ?>
</body>
</html>
