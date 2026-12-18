<?php
declare(strict_types=1);

require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/funciones.php';

$usuarioLogueado = usuario_actual();
if ($usuarioLogueado === null) {
    $metricasPublicas = [];
    foreach ([
        'Áreas verdes cuidadas' => 'SELECT COUNT(*) FROM areas_verdes',
        'Mantenimientos registrados' => 'SELECT COUNT(*) FROM mantenimientos',
        'Personas en la comunidad' => 'SELECT COUNT(*) FROM usuarios WHERE activo = 1',
    ] as $etiqueta => $consulta) {
        $stmt = $pdo->prepare($consulta);
        $stmt->execute();
        $metricasPublicas[$etiqueta] = (int) $stmt->fetchColumn();
    }
    ?>
    <!doctype html>
    <html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Planeta Vivo | Acciones pequeñas, gran impacto</title>
        <link rel="stylesheet" href="assets/css/styles.css">
    </head>
    <body class="landing-page">
    <?php mostrar_navegacion_visitante('inicio'); ?>
    <main>
        <section class="landing-hero page-container">
            <div class="hero-copy">
                <span class="pill"><span class="pill-dot"></span>Cuidado del medioambiente</span>
                <h1>Cuida el planeta con acciones pequeñas y un impacto real.</h1>
                <p class="lead">Descubre maneras sencillas de proteger nuestros espacios naturales y forma parte de una comunidad que actúa todos los días.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="#acciones">Explora acciones <span aria-hidden="true">→</span></a>
                    <a class="button button-secondary" href="#impacto">Conoce el impacto</a>
                </div>
                <div class="public-metrics">
                    <?php foreach ($metricasPublicas as $etiqueta => $valor): ?>
                        <article><strong><?= $valor ?></strong><span><?= escapar($etiqueta) ?></span></article>
                    <?php endforeach; ?>
                </div>
            </div>
            <figure class="image-placeholder hero-image">
                <svg viewBox="0 0 640 440" role="img" aria-label="Ilustración de paisaje natural en formato wireframe">
                    <rect x="1" y="1" width="638" height="438" rx="18" fill="none" stroke="currentColor" stroke-dasharray="8 8"/>
                    <circle cx="470" cy="116" r="44" fill="none" stroke="currentColor" stroke-width="2"/>
                    <path d="M66 340 210 198l90 89 92-116 182 169M66 369h508M178 340v-72m-24 0 24-37 24 37m-24-37v-27m156 104v-97m-32 21 32-52 33 52m-33-52v-38" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="m138 369 72-29 84 29m71 0 87-51 88 51" fill="none" stroke="currentColor" stroke-width="2"/>
                </svg>
                <figcaption><span class="placeholder-icon">□</span>Espacio reservado para fotografía comunitaria</figcaption>
            </figure>
        </section>

        <section class="content-section page-container" id="impacto">
            <div class="section-intro">
                <span class="eyebrow">Un cambio compartido</span>
                <h2>Cómo funciona el impacto</h2>
                <p>Las decisiones cotidianas, sumadas, ayudan a construir comunidades más sanas y sostenibles.</p>
            </div>
            <div class="feature-grid">
                <article class="feature-card"><span class="feature-icon" aria-hidden="true">01</span><h3>Menos residuos</h3><p>Reduce lo que desechas y elige alternativas reutilizables para cuidar el entorno.</p></article>
                <article class="feature-card"><span class="feature-icon" aria-hidden="true">02</span><h3>Más biodiversidad</h3><p>Protege las áreas verdes y crea espacios donde la vida local pueda prosperar.</p></article>
                <article class="feature-card"><span class="feature-icon" aria-hidden="true">03</span><h3>Menos emisiones</h3><p>Elige formas de transporte y consumo que reduzcan tu huella ambiental.</p></article>
            </div>
        </section>

        <section class="content-section content-section-soft" id="acciones">
            <div class="page-container">
                <div class="section-intro">
                    <span class="eyebrow">Empieza hoy</span>
                    <h2>Acciones para empezar hoy</h2>
                    <p>No hace falta cambiarlo todo: escoge una acción y conviértela en hábito.</p>
                </div>
                <div class="action-grid">
                    <article class="action-card"><span class="card-index">01 / RESIDUOS</span><h3>Reduce residuos</h3><p>Planifica tus compras y lleva contigo una botella y una bolsa reutilizables.</p><details><summary>Ver consejos</summary><p>Separa los materiales reciclables, repara antes de reemplazar y evita productos de un solo uso cuando exista una alternativa práctica.</p></details></article>
                    <article class="action-card"><span class="card-index">02 / AGUA</span><h3>Aprovecha el agua</h3><p>Usa el agua con atención en casa y en el cuidado de plantas.</p><details><summary>Ver consejos</summary><p>Riega temprano o al atardecer, revisa fugas y reutiliza agua limpia cuando sea adecuado para tus plantas.</p></details></article>
                    <article class="action-card"><span class="card-index">03 / MOVILIDAD</span><h3>Elige transporte limpio</h3><p>Para trayectos cortos, considera caminar, ir en bicicleta o compartir el viaje.</p><details><summary>Ver consejos</summary><p>Combina diligencias, revisa rutas de transporte público y elige una opción activa cuando sea segura y accesible.</p></details></article>
                </div>
            </div>
        </section>

        <section class="content-section community-section" id="comunidad">
            <div class="page-container">
                <div class="section-intro">
                    <span class="eyebrow">Voces de la comunidad</span>
                    <h2>Lo que dicen quienes ya actúan</h2>
                    <p>Pequeños pasos que se convierten en una forma de vivir.</p>
                </div>
                <div class="testimonial-grid">
                    <article class="testimonial-card"><div class="testimonial-person"><span class="avatar">L</span><div><strong>Lucía Gómez</strong><small>Vecina y voluntaria</small></div></div><blockquote>“Empezamos cuidando el jardín de la cuadra y terminamos reuniendo a todo el vecindario.”</blockquote></article>
                    <article class="testimonial-card"><div class="testimonial-person"><span class="avatar">M</span><div><strong>Mateo Ruiz</strong><small>Estudiante</small></div></div><blockquote>“Compartir ideas prácticas me ayudó a convertir la sostenibilidad en parte de mi rutina.”</blockquote></article>
                    <article class="testimonial-card"><div class="testimonial-person"><span class="avatar">S</span><div><strong>Sofía Martínez</strong><small>Promotora ambiental</small></div></div><blockquote>“Cada espacio verde cuidado es una oportunidad para conectar y mejorar nuestra comunidad.”</blockquote></article>
                </div>
            </div>
        </section>

        <section class="cta-section page-container">
            <div><span class="eyebrow">Da el siguiente paso</span><h2>¿Estás listo para actuar por el planeta?</h2><p>Únete a la comunidad y descubre cómo participar.</p></div>
            <div class="hero-actions"><a class="button button-light" href="registro.php">Únete a la comunidad</a><a class="button button-outline-light" href="login.php">Iniciar sesión</a></div>
        </section>
    </main>
    <?php mostrar_pie(); ?>
    </body>
    </html>
    <?php
    exit;
}

$vista = is_string($_GET['vista'] ?? null) ? $_GET['vista'] : '';
$tablaSolicitada = $_GET['tabla'] ?? null;
$vista = $vista === 'inicio' || $tablaSolicitada === null ? 'inicio' : 'tabla';
$tabla = null;
$entidad = null;
$columnas = [];
$registros = [];
$busqueda = is_string($_GET['buscar'] ?? null) ? trim($_GET['buscar']) : '';
$errores = [];

if ($vista === 'tabla') {
    [$tabla, $entidad] = obtener_tabla($entidades, $tablaSolicitada);
    $columnas = array_keys($entidad['list']);
    $sql = 'SELECT ' . implode(', ', $columnas) . ' FROM ' . $tabla;
    $parametros = [];
    if ($busqueda !== '') {
        $condiciones = [];
        foreach ($columnas as $indice => $columna) {
            $marcador = ':buscar' . $indice;
            $condiciones[] = 'CAST(' . $columna . ' AS CHAR) LIKE ' . $marcador;
            $parametros[$marcador] = '%' . $busqueda . '%';
        }
        $sql .= ' WHERE ' . implode(' OR ', $condiciones);
    }
    $sql .= ' ORDER BY ' . $entidad['id'];
    $stmt = $pdo->prepare($sql);
    $stmt->execute($parametros);
    $registros = $stmt->fetchAll();
}

$stmt = $pdo->prepare('SELECT COUNT(*) FROM areas_verdes');
$stmt->execute();
$totalAreas = (int) $stmt->fetchColumn();
$stmt = $pdo->prepare("SELECT COUNT(*) FROM mantenimientos WHERE estado_tarea IN ('Pendiente', 'En Progreso', 'Programado')");
$stmt->execute();
$mantenimientosPendientes = (int) $stmt->fetchColumn();
$stmt = $pdo->prepare('SELECT COUNT(*) FROM reportes_danos');
$stmt->execute();
$totalReportes = (int) $stmt->fetchColumn();
$stmt = $pdo->prepare('SELECT COUNT(*) FROM usuarios WHERE activo = 1');
$stmt->execute();
$usuariosActivos = (int) $stmt->fetchColumn();

$accesosHoy = 0;
try {
    foreach (leer_eventos_auditoria() as $evento) {
        if (($evento['tipo'] ?? '') === 'acceso' && ($evento['evento'] ?? '') === 'login_exitoso' && substr((string) ($evento['fecha_hora'] ?? ''), 0, 10) === date('Y-m-d')) {
            $accesosHoy++;
        }
    }
} catch (RuntimeException $error) {
    error_log('Error al leer accesos para el panel: ' . $error->getMessage());
    $errores[] = 'No se pudo leer el resumen de accesos de la bitácora.';
}

$kpis = [
    ['Áreas verdes', $totalAreas, 'index.php?tabla=areas_verdes'],
    ['Mantenimientos pendientes', $mantenimientosPendientes, 'index.php?tabla=mantenimientos'],
    ['Reportes de daños', $totalReportes, 'index.php?tabla=reportes_danos'],
    ['Usuarios activos', $usuariosActivos, es_admin() ? 'usuarios.php' : 'index.php?vista=inicio'],
    ['Accesos de hoy', $accesosHoy, es_admin() ? 'auditoria.php' : 'index.php?vista=inicio'],
];
$mensaje = $_SESSION['mensaje'] ?? null;
unset($_SESSION['mensaje']);
$nombreSesion = (string) $usuarioLogueado['nombre'];
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $vista === 'tabla' ? escapar((string) $entidad['plural']) : 'Inicio' ?> | Planeta Vivo</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<?php mostrar_navegacion($vista === 'tabla' ? (string) $tabla : 'inicio'); ?>
<main>
    <div class="page-container">
        <section class="welcome-banner">
            <span class="welcome-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"/></svg></span>
            <div><h1>¡Qué bueno tenerte aquí, <?= escapar($nombreSesion) ?>!</h1><p><?= es_admin() ? 'Administra la información y acompaña el cuidado de las áreas verdes.' : 'Explora la información y descubre nuevas formas de cuidar tus espacios verdes.' ?></p></div>
            <span class="badge badge-neutral">• Sesión iniciada</span>
        </section>

        <?php if (is_string($mensaje)): ?><p class="alert alert-success" role="status"><?= escapar($mensaje) ?></p><?php endif; ?>
        <?php foreach ($errores as $error): ?><p class="alert alert-error" role="alert"><?= escapar($error) ?></p><?php endforeach; ?>

        <?php if ($vista === 'inicio'): ?>
            <section class="dashboard-hero">
                <div><span class="eyebrow">Tu comunidad, más verde</span><h2>Tu próxima acción empieza aquí.</h2><p class="lead">Consulta cómo evoluciona el sistema, encuentra información de tus espacios y elige una forma de participar.</p><a class="button button-primary" href="index.php?tabla=areas_verdes">Explorar áreas verdes <span aria-hidden="true">→</span></a></div>
                <figure class="image-placeholder dashboard-image">
                    <svg viewBox="0 0 480 300" role="img" aria-label="Paisaje comunitario en formato wireframe"><rect x="1" y="1" width="478" height="298" rx="14" fill="none" stroke="currentColor" stroke-dasharray="7 7"/><circle cx="355" cy="78" r="29" fill="none" stroke="currentColor" stroke-width="2"/><path d="m44 232 106-105 70 68 75-91 141 128M40 254h398m-322-22v-54m-19 0 19-28 18 28m-18-28v-22m132 104v-71m-24 17 24-38 25 38m-25-38v-21" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <figcaption>Espacio reservado para fotografía comunitaria</figcaption>
                </figure>
            </section>
            <section class="kpi-grid" aria-label="Resumen del sistema">
                <?php foreach ($kpis as [$etiqueta, $valor, $enlace]): ?>
                    <a class="kpi-card kpi-link" href="<?= escapar($enlace) ?>"><span><?= escapar($etiqueta) ?></span><strong><?= (int) $valor ?></strong><small>Ver detalle <span aria-hidden="true">→</span></small></a>
                <?php endforeach; ?>
            </section>
            <section class="panel quick-links"><div class="section-heading"><div><h2>Accesos rápidos</h2><p class="muted">Ve directamente a una sección operativa.</p></div></div><div class="quick-link-grid">
                <?php foreach ([
                    'areas_verdes' => 'Áreas verdes',
                    'personal' => 'Personal',
                    'mantenimientos' => 'Mantenimientos',
                    'reportes_danos' => 'Reportes de daños',
                ] as $clave => $etiqueta): ?>
                    <a href="index.php?tabla=<?= escapar($clave) ?>"><span><?= escapar($etiqueta) ?></span><span aria-hidden="true">↗</span></a>
                <?php endforeach; ?>
            </div></section>
            <section class="content-section compact-section" id="impacto"><div class="section-intro"><span class="eyebrow">Un cambio compartido</span><h2>Cómo funciona el impacto</h2><p>Cada hábito suma cuando se comparte con la comunidad.</p></div><div class="feature-grid">
                <article class="feature-card"><span class="feature-icon">01</span><h3>Menos residuos</h3><p>Reutiliza, repara y separa los materiales que pueden tener una nueva vida.</p></article>
                <article class="feature-card"><span class="feature-icon">02</span><h3>Más biodiversidad</h3><p>Cuida las áreas verdes y favorece espacios para las especies locales.</p></article>
                <article class="feature-card"><span class="feature-icon">03</span><h3>Menos emisiones</h3><p>Considera opciones de movilidad y consumo más conscientes.</p></article>
            </div></section>
            <section class="content-section compact-section" id="acciones"><div class="section-intro"><span class="eyebrow">Ideas para hoy</span><h2>Acciones para empezar hoy</h2></div><div class="action-grid">
                <article class="action-card"><span class="card-index">01 / RESIDUOS</span><h3>Reduce residuos</h3><details><summary>Ver consejos</summary><p>Planifica compras, reutiliza envases y separa los materiales reciclables.</p></details></article>
                <article class="action-card"><span class="card-index">02 / AGUA</span><h3>Aprovecha el agua</h3><details><summary>Ver consejos</summary><p>Revisa fugas y riega las plantas en las horas más frescas del día.</p></details></article>
                <article class="action-card"><span class="card-index">03 / MOVILIDAD</span><h3>Elige transporte limpio</h3><details><summary>Ver consejos</summary><p>Combina viajes y considera caminar, pedalear o compartir transporte.</p></details></article>
            </div></section>
            <section class="cta-section dashboard-cta"><div><span class="eyebrow">Sigue participando</span><h2>Tu próxima acción empieza aquí.</h2><p>Explora las áreas verdes y conoce las tareas que ayudan a cuidarlas.</p></div><a class="button button-light" href="index.php?tabla=mantenimientos">Ver mantenimientos</a></section>
        <?php else: ?>
            <section class="page-heading"><div><p class="eyebrow">Panel de control</p><h2><?= escapar((string) $entidad['plural']) ?></h2><p class="muted">Información disponible para consulta<?= es_admin() ? ' y gestión' : '' ?>.</p></div>
                <?php if (es_admin()): ?><a class="button button-primary" href="crear.php?tabla=<?= escapar((string) $tabla) ?>">+ Crear registro</a><?php endif; ?>
            </section>
            <section class="kpi-grid" aria-label="Resumen del sistema">
                <?php foreach ($kpis as [$etiqueta, $valor, $enlace]): ?><a class="kpi-card kpi-link" href="<?= escapar($enlace) ?>"><span><?= escapar($etiqueta) ?></span><strong><?= (int) $valor ?></strong></a><?php endforeach; ?>
            </section>
            <section class="panel">
                <form class="search-form" method="get" action="index.php">
                    <input type="hidden" name="tabla" value="<?= escapar((string) $tabla) ?>">
                    <label class="sr-only" for="buscar">Buscar en <?= escapar((string) $entidad['plural']) ?></label>
                    <input id="buscar" type="search" name="buscar" value="<?= escapar($busqueda) ?>" placeholder="Buscar por cualquier campo...">
                    <button class="button button-secondary" type="submit">Buscar</button>
                    <?php if ($busqueda !== ''): ?><a class="button button-quiet" href="index.php?tabla=<?= escapar((string) $tabla) ?>">Limpiar</a><?php endif; ?>
                </form>
                <?php if ($registros === []): ?>
                    <p class="empty-state"><?= $busqueda === '' ? 'No hay registros para mostrar.' : 'No se encontraron coincidencias.' ?></p>
                <?php else: ?>
                    <div class="table-wrap"><table class="data-table">
                        <thead><tr><?php foreach ($entidad['list'] as $etiqueta): ?><th scope="col"><?= escapar($etiqueta) ?></th><?php endforeach; ?><?php if (es_admin()): ?><th scope="col">Acciones</th><?php endif; ?></tr></thead>
                        <tbody><?php foreach ($registros as $registro): ?>
                            <tr>
                                <?php foreach ($columnas as $columna): ?>
                                    <?php $valor = (string) ($registro[$columna] ?? ''); ?>
                                    <td>
                                        <?php if (in_array($columna, ['estado_actual', 'estado_tarea', 'estado_reporte'], true) && $valor !== ''): ?>
                                            <?php $estado = strtolower(strtr($valor, ['Ó' => 'ó', 'Í' => 'í', 'Á' => 'á', 'É' => 'é', 'Ú' => 'ú'])); ?>
                                            <?php $claseEstado = in_array($estado, ['óptimo', 'completado', 'atendido'], true) ? 'badge-good' : (in_array($estado, ['pendiente', 'en progreso', 'en revisión', 'programado', 'recibido', 'requiere atención'], true) ? 'badge-warning' : (in_array($estado, ['crítico', 'inactivo'], true) ? 'badge-danger' : 'badge-neutral')); ?>
                                            <span class="badge <?= $claseEstado ?>"><?= escapar($valor) ?></span>
                                        <?php else: ?>
                                            <?= escapar($valor) ?>
                                        <?php endif; ?>
                                    </td>
                                <?php endforeach; ?>
                                <?php if (es_admin()): ?><td class="row-actions">
                                    <form action="editar.php" method="get"><input type="hidden" name="tabla" value="<?= escapar((string) $tabla) ?>"><input type="hidden" name="id" value="<?= (int) $registro[$entidad['id']] ?>"><button class="button button-small button-secondary" type="submit">Editar</button></form>
                                    <form action="eliminar.php" method="post"><input type="hidden" name="csrf_token" value="<?= escapar(token_csrf()) ?>"><input type="hidden" name="tabla" value="<?= escapar((string) $tabla) ?>"><input type="hidden" name="id" value="<?= (int) $registro[$entidad['id']] ?>"><button class="button button-small button-danger" type="submit">Eliminar</button></form>
                                </td><?php endif; ?>
                            </tr>
                        <?php endforeach; ?></tbody>
                    </table></div>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </div>
</main>
<?php mostrar_pie(); ?>
</body>
</html>
