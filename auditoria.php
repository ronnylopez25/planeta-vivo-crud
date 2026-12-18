<?php
declare(strict_types=1);

require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/funciones.php';

requerir_admin();
$usuarioFiltro = is_string($_GET['usuario'] ?? null) ? trim($_GET['usuario']) : '';
$eventoFiltro = $_GET['evento'] ?? '';
$desde = is_string($_GET['desde'] ?? null) ? $_GET['desde'] : '';
$hasta = is_string($_GET['hasta'] ?? null) ? $_GET['hasta'] : '';
$errores = [];
$eventosValidos = ['login_exitoso', 'login_fallido', 'logout'];
if (!is_string($eventoFiltro) || ($eventoFiltro !== '' && !in_array($eventoFiltro, $eventosValidos, true))) {
    $eventoFiltro = '';
}
foreach (['desde', 'hasta'] as $nombre) {
    $fecha = $$nombre;
    $fechaParseada = $fecha === '' ? false : DateTime::createFromFormat('!Y-m-d', $fecha);
    if ($fecha !== '' && ($fechaParseada === false || $fechaParseada->format('Y-m-d') !== $fecha)) {
        $$nombre = '';
        $errores[] = 'Una fecha de filtro no tiene un formato válido.';
    }
}

$accesos = [];
$acciones = [];
try {
    foreach (leer_eventos_auditoria() as $registro) {
        if ($registro['tipo'] === 'acceso') {
            $accesos[] = $registro;
        } elseif ($registro['tipo'] === 'accion') {
            $acciones[] = $registro;
        }
    }
} catch (RuntimeException $error) {
    error_log('Error al leer la bitácora: ' . $error->getMessage());
    $errores[] = 'No se pudo leer el archivo privado de auditoría.';
}

$accesos = array_values(array_filter($accesos, static function (array $acceso) use ($usuarioFiltro, $eventoFiltro, $desde, $hasta): bool {
    if ($usuarioFiltro !== '' && stripos((string) ($acceso['usuario_ingresado'] ?? ''), $usuarioFiltro) === false) {
        return false;
    }
    if ($eventoFiltro !== '' && ($acceso['evento'] ?? '') !== $eventoFiltro) {
        return false;
    }
    $fecha = (string) ($acceso['fecha_hora'] ?? '');
    if ($desde !== '' && substr($fecha, 0, 10) < $desde) {
        return false;
    }
    if ($hasta !== '' && substr($fecha, 0, 10) > $hasta) {
        return false;
    }

    return true;
}));
usort($accesos, static fn(array $a, array $b): int => strcmp((string) ($b['fecha_hora'] ?? ''), (string) ($a['fecha_hora'] ?? '')));
usort($acciones, static fn(array $a, array $b): int => strcmp((string) ($b['fecha_hora'] ?? ''), (string) ($a['fecha_hora'] ?? '')));
$accesos = array_slice($accesos, 0, 500);
$acciones = array_slice($acciones, 0, 500);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bitácora y accesos | Planeta Vivo</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<?php mostrar_navegacion('auditoria'); ?>
<main>
    <div class="page-container">
        <section class="page-heading"><div><p class="eyebrow">Seguridad y seguimiento</p><h1>Bitácora y accesos</h1><p class="muted">Consulta los inicios de sesión y los cambios realizados en el sistema.</p></div></section>
        <?php foreach ($errores as $error): ?><p class="alert alert-error" role="alert"><?= escapar($error) ?></p><?php endforeach; ?>

        <section class="panel" id="accesos">
            <div class="section-heading"><div><h2>Historial de accesos</h2><p class="muted">Eventos guardados fuera del directorio público.</p></div></div>
            <form class="filter-form" method="get" action="auditoria.php#accesos">
                <div class="field"><label for="usuario">Usuario</label><input id="usuario" name="usuario" value="<?= escapar($usuarioFiltro) ?>" placeholder="Cuenta"></div>
                <div class="field"><label for="evento">Evento</label><select id="evento" name="evento">
                    <option value="">Todos</option>
                    <option value="login_exitoso"<?= $eventoFiltro === 'login_exitoso' ? ' selected' : '' ?>>Inicio exitoso</option>
                    <option value="login_fallido"<?= $eventoFiltro === 'login_fallido' ? ' selected' : '' ?>>Inicio fallido</option>
                    <option value="logout"<?= $eventoFiltro === 'logout' ? ' selected' : '' ?>>Cierre de sesión</option>
                </select></div>
                <div class="field"><label for="desde">Desde</label><input type="date" id="desde" name="desde" value="<?= escapar($desde) ?>"></div>
                <div class="field"><label for="hasta">Hasta</label><input type="date" id="hasta" name="hasta" value="<?= escapar($hasta) ?>"></div>
                <div class="form-actions"><button class="button button-primary" type="submit">Filtrar</button><a class="button button-quiet" href="auditoria.php">Limpiar</a></div>
            </form>
            <?php if ($accesos === []): ?>
                <p class="empty-state">No hay accesos que coincidan con los filtros.</p>
            <?php else: ?>
                <div class="table-wrap"><table class="data-table">
                    <thead><tr><th>Usuario</th><th>Rol en sesión</th><th>Acceso solicitado</th><th>Evento</th><th>Fecha y hora</th><th>IP</th><th>Navegador</th></tr></thead>
                    <tbody><?php foreach ($accesos as $acceso): ?>
                        <tr>
                            <td><?= escapar((string) ($acceso['usuario_ingresado'] ?? '')) ?></td>
                            <td><?= escapar((string) ($acceso['rol_en_sesion'] ?? '—')) ?></td>
                            <td><?= escapar((string) ($acceso['tipo_acceso_solicitado'] ?? '')) ?></td>
                            <td><span class="badge <?= ($acceso['evento'] ?? '') === 'login_exitoso' ? 'badge-good' : (($acceso['evento'] ?? '') === 'login_fallido' ? 'badge-danger' : 'badge-neutral') ?>"><?= escapar((string) ($acceso['evento'] ?? '')) ?></span></td>
                            <td><?= escapar((string) ($acceso['fecha_hora'] ?? '')) ?></td>
                            <td><?= escapar((string) ($acceso['ip_direccion'] ?? '')) ?></td>
                            <td class="user-agent"><?= escapar((string) ($acceso['user_agent'] ?? '—')) ?></td>
                        </tr>
                    <?php endforeach; ?></tbody>
                </table></div>
            <?php endif; ?>
        </section>

        <section class="panel" id="movimientos">
            <div class="section-heading"><div><h2>Registro de movimientos</h2><p class="muted">Creaciones, ediciones, eliminaciones y cambios de cuentas.</p></div></div>
            <?php if ($acciones === []): ?>
                <p class="empty-state">Todavía no hay movimientos registrados.</p>
            <?php else: ?>
                <div class="table-wrap"><table class="data-table">
                    <thead><tr><th>Responsable</th><th>Acción</th><th>Módulo</th><th>ID registro</th><th>Detalle</th><th>IP</th><th>Fecha y hora</th></tr></thead>
                    <tbody><?php foreach ($acciones as $accion): ?>
                        <tr>
                            <td><?= escapar((string) ($accion['usuario_nombre'] ?? '')) ?></td>
                            <td><span class="badge badge-neutral"><?= escapar((string) ($accion['accion'] ?? '')) ?></span></td>
                            <td><?= escapar((string) ($accion['modulo'] ?? '')) ?></td>
                            <td><?= escapar((string) ($accion['registro_id'] ?? '—')) ?></td>
                            <td><?= escapar((string) ($accion['detalle'] ?? '')) ?></td>
                            <td><?= escapar((string) ($accion['ip_direccion'] ?? '')) ?></td>
                            <td><?= escapar((string) ($accion['fecha_hora'] ?? '')) ?></td>
                        </tr>
                    <?php endforeach; ?></tbody>
                </table></div>
            <?php endif; ?>
        </section>
    </div>
</main>
<?php mostrar_pie(); ?>
</body>
</html>
