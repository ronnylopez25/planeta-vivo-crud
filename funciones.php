<?php
declare(strict_types=1);

$entidades = [
    'areas_verdes' => [
        'plural' => 'Áreas verdes',
        'id' => 'id_area',
        'list' => [
            'id_area' => 'ID',
            'nombre' => 'Nombre',
            'ubicacion' => 'Ubicación',
            'superficie_m2' => 'Superficie (m²)',
            'estado_actual' => 'Estado actual',
            'descripcion' => 'Descripción',
        ],
        'fields' => [
            'nombre' => ['label' => 'Nombre', 'type' => 'text', 'required' => true, 'max' => 100],
            'ubicacion' => ['label' => 'Ubicación', 'type' => 'text', 'required' => true, 'max' => 150],
            'superficie_m2' => ['label' => 'Superficie (m²)', 'type' => 'number', 'required' => false, 'step' => '0.01'],
            'estado_actual' => ['label' => 'Estado actual', 'type' => 'text', 'required' => false, 'max' => 50, 'default' => true],
            'descripcion' => ['label' => 'Descripción', 'type' => 'textarea', 'required' => false],
        ],
    ],
    'personal' => [
        'plural' => 'Personal',
        'id' => 'id_personal',
        'list' => [
            'id_personal' => 'ID',
            'nombre' => 'Nombre',
            'apellido' => 'Apellido',
            'cargo' => 'Cargo',
            'telefono' => 'Teléfono',
            'correo' => 'Correo',
            'nombre_usuario' => 'Nombre de usuario',
            'rol' => 'Rol',
            'fecha_registro' => 'Fecha de registro',
        ],
        'fields' => [
            'nombre' => ['label' => 'Nombre', 'type' => 'text', 'required' => true, 'max' => 50],
            'apellido' => ['label' => 'Apellido', 'type' => 'text', 'required' => true, 'max' => 50],
            'cargo' => ['label' => 'Cargo', 'type' => 'text', 'required' => true, 'max' => 50],
            'telefono' => ['label' => 'Teléfono', 'type' => 'text', 'required' => false, 'max' => 20],
            'correo' => ['label' => 'Correo', 'type' => 'email', 'required' => true, 'max' => 100],
            'nombre_usuario' => ['label' => 'Nombre de usuario', 'type' => 'text', 'required' => true, 'max' => 50],
            'password_hash' => ['label' => 'Contraseña', 'type' => 'password', 'required' => true],
            'rol' => ['label' => 'Rol', 'type' => 'select', 'required' => false, 'default' => true, 'options' => ['admin' => 'Administrador', 'personal' => 'Personal']],
        ],
    ],
    'mantenimientos' => [
        'plural' => 'Mantenimientos',
        'id' => 'id_mantenimiento',
        'list' => [
            'id_mantenimiento' => 'ID',
            'id_area' => 'Área',
            'id_personal' => 'Personal',
            'tipo_actividad' => 'Tipo de actividad',
            'fecha_programada' => 'Fecha programada',
            'estado_tarea' => 'Estado de tarea',
            'observaciones' => 'Observaciones',
        ],
        'fields' => [
            'id_area' => ['label' => 'Área verde', 'type' => 'foreign', 'required' => true, 'source' => 'areas_verdes'],
            'id_personal' => ['label' => 'Personal asignado', 'type' => 'foreign', 'required' => true, 'source' => 'personal'],
            'tipo_actividad' => ['label' => 'Tipo de actividad', 'type' => 'text', 'required' => true, 'max' => 100],
            'fecha_programada' => ['label' => 'Fecha programada', 'type' => 'date', 'required' => true],
            'estado_tarea' => ['label' => 'Estado de tarea', 'type' => 'text', 'required' => false, 'max' => 30, 'default' => true],
            'observaciones' => ['label' => 'Observaciones', 'type' => 'textarea', 'required' => false],
        ],
    ],
    'reportes_danos' => [
        'plural' => 'Reportes de daños',
        'id' => 'id_reporte',
        'list' => [
            'id_reporte' => 'ID',
            'id_area' => 'Área',
            'usuario_reporta' => 'Usuario que reporta',
            'descripcion_dano' => 'Descripción del daño',
            'fecha_reporte' => 'Fecha del reporte',
            'estado_reporte' => 'Estado del reporte',
        ],
        'fields' => [
            'id_area' => ['label' => 'Área verde', 'type' => 'foreign', 'required' => true, 'source' => 'areas_verdes'],
            'usuario_reporta' => ['label' => 'Usuario que reporta', 'type' => 'text', 'required' => true, 'max' => 100],
            'descripcion_dano' => ['label' => 'Descripción del daño', 'type' => 'textarea', 'required' => true],
            'fecha_reporte' => ['label' => 'Fecha del reporte', 'type' => 'datetime-local', 'required' => false, 'default' => true],
            'estado_reporte' => ['label' => 'Estado del reporte', 'type' => 'text', 'required' => false, 'max' => 30, 'default' => true],
        ],
    ],
];

function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function longitud_texto(string $valor): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($valor, 'UTF-8');
    }

    $longitud = preg_match_all('/./us', $valor);

    return $longitud === false ? strlen($valor) : $longitud;
}

function recortar_texto(string $valor, int $limite): string
{
    if (function_exists('mb_substr')) {
        return mb_substr($valor, 0, $limite, 'UTF-8');
    }

    $caracteres = preg_split('//u', $valor, -1, PREG_SPLIT_NO_EMPTY);

    return $caracteres === false ? substr($valor, 0, $limite) : implode('', array_slice($caracteres, 0, $limite));
}

function token_csrf(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verificar_token_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !hash_equals(token_csrf(), $token)) {
        http_response_code(403);
        exit('La solicitud no es válida. Recargue la página e inténtelo de nuevo.');
    }
}

function ip_cliente(): string
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';

    return is_string($ip) && filter_var($ip, FILTER_VALIDATE_IP) !== false ? $ip : '0.0.0.0';
}

function ruta_archivo_auditoria(bool $crearDirectorio = true): string
{
    $directorio = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'planeta_vivo_' . substr(hash('sha256', __DIR__), 0, 16);
    if ($crearDirectorio && !is_dir($directorio) && !mkdir($directorio, 0700, true) && !is_dir($directorio)) {
        throw new RuntimeException('No se pudo crear el directorio privado de auditoría.');
    }

    $rutaReal = realpath($directorio);
    if ($crearDirectorio && $rutaReal === false) {
        throw new RuntimeException('No se pudo resolver el directorio privado de auditoría.');
    }

    return ($rutaReal === false ? $directorio : $rutaReal) . DIRECTORY_SEPARATOR . 'eventos.jsonl';
}

function guardar_evento_auditoria(array $evento): void
{
    try {
        $linea = json_encode($evento, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
    } catch (JsonException $error) {
        throw new RuntimeException('No se pudo serializar el evento de auditoría.', 0, $error);
    }

    $ruta = ruta_archivo_auditoria();
    $bytes = file_put_contents($ruta, $linea . PHP_EOL, FILE_APPEND | LOCK_EX);
    if ($bytes === false || $bytes !== strlen($linea . PHP_EOL)) {
        throw new RuntimeException('No se pudo escribir el evento en el archivo privado de auditoría.');
    }
}

function leer_eventos_auditoria(): array
{
    $ruta = ruta_archivo_auditoria(false);
    if (!is_file($ruta)) {
        return [];
    }

    $lineas = file($ruta, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lineas === false) {
        throw new RuntimeException('No se pudo leer el archivo privado de auditoría.');
    }

    $eventos = [];
    foreach ($lineas as $linea) {
        try {
            $evento = json_decode($linea, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $error) {
            throw new RuntimeException('El archivo privado de auditoría contiene una entrada inválida.', 0, $error);
        }

        if (!is_array($evento) || !in_array($evento['tipo'] ?? null, ['acceso', 'accion'], true)) {
            throw new RuntimeException('El archivo privado de auditoría contiene una entrada con formato inválido.');
        }

        $eventos[] = $evento;
    }

    return $eventos;
}

function registrar_acceso(
    string $usuarioIngresado,
    string $tipoAcceso,
    string $evento,
    ?int $usuarioId = null,
    ?string $rol = null
): void {
    if (!in_array($evento, ['login_exitoso', 'login_fallido', 'logout'], true)) {
        throw new InvalidArgumentException('El tipo de evento de acceso no es válido.');
    }

    guardar_evento_auditoria([
        'tipo' => 'acceso',
        'usuario_id' => $usuarioId,
        'usuario_ingresado' => recortar_texto($usuarioIngresado, 50),
        'rol_en_sesion' => $rol,
        'tipo_acceso_solicitado' => recortar_texto($tipoAcceso, 20),
        'evento' => $evento,
        'ip_direccion' => ip_cliente(),
        'user_agent' => isset($_SERVER['HTTP_USER_AGENT'])
            ? recortar_texto((string) $_SERVER['HTTP_USER_AGENT'], 255)
            : null,
        'fecha_hora' => date('Y-m-d H:i:s'),
    ]);
}

function registrar_accion(
    string $accion,
    string $modulo,
    ?int $registroId,
    string $detalle
): void {
    if (!in_array($accion, ['CREAR', 'EDITAR', 'ELIMINAR', 'CAMBIO_ROL', 'CAMBIO_ESTADO', 'RESET_PASSWORD'], true)) {
        throw new InvalidArgumentException('El tipo de acción de auditoría no es válido.');
    }

    $usuario = usuario_actual();
    if ($usuario === null) {
        throw new LogicException('No hay una sesión válida para registrar la acción.');
    }

    guardar_evento_auditoria([
        'tipo' => 'accion',
        'usuario_id' => (int) $usuario['id'],
        'usuario_nombre' => recortar_texto((string) $usuario['nombre'], 100),
        'accion' => $accion,
        'modulo' => recortar_texto($modulo, 50),
        'registro_id' => $registroId,
        'detalle' => $detalle,
        'ip_direccion' => ip_cliente(),
        'fecha_hora' => date('Y-m-d H:i:s'),
    ]);
}

function mostrar_navegacion(string $seccion = ''): void
{
    $usuario = usuario_actual();
    $nombre = (string) ($usuario['nombre'] ?? '');
    $inicial = recortar_texto($nombre, 1);
    ?>
    <header class="site-header">
        <a class="brand" href="index.php" aria-label="Planeta Vivo, inicio">
            <svg viewBox="0 0 40 40" aria-hidden="true"><path d="M20 3C10 3 4 9 4 19c0 10 7 17 17 17 9 0 15-6 15-16 0-5-2-10-6-14-3-2-6-3-10-3Zm-2 28c-6-2-9-7-8-13 5 0 9 2 11 6 1-7 5-12 11-14-1 10-5 17-14 21Z"/></svg>
            <span>Planeta Vivo<small>Gestión de áreas verdes</small></span>
        </a>
        <nav class="main-nav" aria-label="Secciones">
            <a class="<?= $seccion === 'inicio' ? 'is-active' : '' ?>" href="index.php?vista=inicio">Inicio</a>
            <?php foreach ([
                'areas_verdes' => 'Áreas verdes',
                'personal' => 'Personal',
                'mantenimientos' => 'Mantenimientos',
                'reportes_danos' => 'Reportes de daños',
            ] as $tabla => $etiqueta): ?>
                <a class="<?= $seccion === $tabla ? 'is-active' : '' ?>" href="index.php?tabla=<?= escapar($tabla) ?>"><?= escapar($etiqueta) ?></a>
            <?php endforeach; ?>
            <?php if (es_admin()): ?>
                <a class="<?= $seccion === 'usuarios' ? 'is-active' : '' ?>" href="usuarios.php">Usuarios</a>
                <a class="<?= $seccion === 'auditoria' ? 'is-active' : '' ?>" href="auditoria.php">Auditoría</a>
            <?php endif; ?>
        </nav>
        <div class="session-area">
            <?php if ($usuario !== null): ?>
                <span class="account-chip"><span class="avatar"><?= escapar($inicial) ?></span><span class="session-name"><?= escapar($nombre) ?></span></span>
                <span class="badge badge-neutral"><?= $usuario['rol'] === 'admin' ? 'Admin' : 'Usuario' ?></span>
            <?php endif; ?>
            <form action="logout.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= escapar(token_csrf()) ?>">
                <button class="button button-quiet" type="submit">Cerrar sesión</button>
            </form>
        </div>
    </header>
    <?php
}

function mostrar_navegacion_visitante(string $seccion = ''): void
{
    ?>
    <header class="site-header visitor-header">
        <a class="brand" href="index.php" aria-label="Planeta Vivo, inicio">
            <svg viewBox="0 0 40 40" aria-hidden="true"><path d="M20 3C10 3 4 9 4 19c0 10 7 17 17 17 9 0 15-6 15-16 0-5-2-10-6-14-3-2-6-3-10-3Zm-2 28c-6-2-9-7-8-13 5 0 9 2 11 6 1-7 5-12 11-14-1 10-5 17-14 21Z"/></svg>
            <span>Planeta Vivo<small>Pequeñas acciones, gran impacto</small></span>
        </a>
        <nav class="main-nav" aria-label="Navegación principal">
            <a class="<?= $seccion === 'inicio' ? 'is-active' : '' ?>" href="index.php">Inicio</a>
            <a href="index.php#impacto">Impacto</a>
            <a href="index.php#acciones">Acciones</a>
            <a href="index.php#comunidad">Comunidad</a>
        </nav>
        <div class="visitor-actions">
            <a class="button button-quiet" href="login.php">Iniciar sesión</a>
            <a class="button button-primary" href="registro.php">Regístrate</a>
        </div>
    </header>
    <?php
}

function mostrar_pie(bool $compacto = false): void
{
    if ($compacto) {
        ?>
        <footer class="auth-footer-bar">
            <a class="brand" href="index.php"><svg viewBox="0 0 40 40" aria-hidden="true"><path d="M20 3C10 3 4 9 4 19c0 10 7 17 17 17 9 0 15-6 15-16 0-5-2-10-6-14-3-2-6-3-10-3Zm-2 28c-6-2-9-7-8-13 5 0 9 2 11 6 1-7 5-12 11-14-1 10-5 17-14 21Z"/></svg><span>Planeta Vivo</span></a>
            <span>© 2026 Planeta Vivo</span>
            <a href="index.php">Inicio</a>
        </footer>
        <?php
        return;
    }
    ?>
    <footer class="site-footer">
        <div class="footer-grid">
            <div class="footer-brand">
                <a class="brand" href="index.php"><svg viewBox="0 0 40 40" aria-hidden="true"><path d="M20 3C10 3 4 9 4 19c0 10 7 17 17 17 9 0 15-6 15-16 0-5-2-10-6-14-3-2-6-3-10-3Zm-2 28c-6-2-9-7-8-13 5 0 9 2 11 6 1-7 5-12 11-14-1 10-5 17-14 21Z"/></svg><span>Planeta Vivo<small>Acciones que transforman</small></span></a>
                <p>Un espacio para conocer, cuidar y mejorar nuestras áreas verdes.</p>
            </div>
            <div><h2>Explora</h2><a href="index.php#impacto">Impacto</a><a href="index.php#acciones">Acciones</a><a href="index.php#comunidad">Comunidad</a></div>
            <div><h2>Recursos</h2><a href="index.php?tabla=areas_verdes">Áreas verdes</a><a href="index.php?tabla=reportes_danos">Reportes de daños</a><a href="login.php">Iniciar sesión</a></div>
            <div><h2>Síguenos</h2><a href="index.php#comunidad">Comunidad Planeta Vivo</a><p>Conecta y participa desde el sistema.</p></div>
        </div>
        <div class="footer-bottom"><span>© 2026 Planeta Vivo</span><span>Comprometidos con espacios verdes para todos.</span></div>
    </footer>
    <?php
}

function usuario_actual(): ?array
{
    global $pdo;
    static $consultado = false;
    static $usuarioActual = null;

    if ($consultado) {
        return $usuarioActual;
    }

    $consultado = true;
    $id = $_SESSION['usuario_id'] ?? null;

    if (!is_int($id) || $id < 1) {
        return null;
    }

    $stmt = $pdo->prepare('SELECT id, nombre, usuario, rol, activo FROM usuarios WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $usuario = $stmt->fetch();

    if ($usuario === false || (int) $usuario['activo'] !== 1) {
        unset($_SESSION['usuario_id']);
        return null;
    }

    $usuarioActual = $usuario;

    return $usuarioActual;
}

function es_admin(): bool
{
    return (usuario_actual()['rol'] ?? null) === 'admin';
}

function requerir_login(): void
{
    if (usuario_actual() === null) {
        $_SESSION['mensaje'] = 'Inicie sesión para continuar.';
        header('Location: login.php');
        exit;
    }
}

function requerir_admin(): void
{
    requerir_login();

    if (!es_admin()) {
        http_response_code(403);
        exit('No tiene permiso para acceder a esta sección.');
    }
}

function validar_nombre_usuario(mixed $valor): string
{
    if (!is_string($valor)) {
        throw new InvalidArgumentException('El nombre de usuario es obligatorio.');
    }

    $usuario = trim($valor);
    $longitud = longitud_texto($usuario);

    if ($longitud < 3 || $longitud > 50 || preg_match('/\A[a-zA-Z0-9._-]+\z/', $usuario) !== 1) {
        throw new InvalidArgumentException('El usuario debe tener entre 3 y 50 caracteres: letras, números, punto, guion o guion bajo.');
    }

    return $usuario;
}

function validar_nombre_persona(mixed $valor): string
{
    if (!is_string($valor)) {
        throw new InvalidArgumentException('El nombre es obligatorio.');
    }

    $nombre = trim($valor);

    if ($nombre === '' || longitud_texto($nombre) > 100) {
        throw new InvalidArgumentException('El nombre es obligatorio y no debe exceder 100 caracteres.');
    }

    return $nombre;
}

function validar_contrasena(mixed $valor): string
{
    if (!is_string($valor) || strlen($valor) < 8) {
        throw new InvalidArgumentException('La contraseña debe tener al menos 8 caracteres.');
    }

    if (PASSWORD_DEFAULT === PASSWORD_BCRYPT && strlen($valor) > 72) {
        throw new InvalidArgumentException('La contraseña no debe exceder 72 bytes.');
    }

    return $valor;
}

function obtener_tabla(array $entidades, mixed $tabla): array
{
    if (!is_string($tabla) || !isset($entidades[$tabla])) {
        http_response_code(404);
        exit('La sección solicitada no existe.');
    }

    return [$tabla, $entidades[$tabla]];
}

function obtener_id(mixed $id): int
{
    $entero = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($entero === false) {
        http_response_code(400);
        exit('El identificador no es válido.');
    }

    return $entero;
}

function valor_campo(array $campo, mixed $valor): mixed
{
    if (!is_string($valor)) {
        throw new InvalidArgumentException('El valor enviado no es válido.');
    }

    $valor = trim($valor);

    if ($valor === '') {
        if ($campo['required']) {
            throw new InvalidArgumentException('El campo ' . $campo['label'] . ' es obligatorio.');
        }

        return null;
    }

    if (isset($campo['max']) && longitud_texto($valor) > $campo['max']) {
        throw new InvalidArgumentException('El campo ' . $campo['label'] . ' excede la longitud permitida.');
    }

    if ($campo['type'] === 'email' && filter_var($valor, FILTER_VALIDATE_EMAIL) === false) {
        throw new InvalidArgumentException('El correo electrónico no tiene un formato válido.');
    }

    if ($campo['type'] === 'number' && (!is_numeric($valor) || (float) $valor < 0)) {
        throw new InvalidArgumentException('El campo ' . $campo['label'] . ' debe ser un número válido.');
    }

    if ($campo['type'] === 'date') {
        $fecha = DateTime::createFromFormat('!Y-m-d', $valor);

        if ($fecha === false || $fecha->format('Y-m-d') !== $valor) {
            throw new InvalidArgumentException('La fecha indicada no es válida.');
        }
    }

    if ($campo['type'] === 'datetime-local') {
        $fecha = DateTime::createFromFormat('!Y-m-d\TH:i', $valor);

        if ($fecha === false || $fecha->format('Y-m-d\TH:i') !== $valor) {
            throw new InvalidArgumentException('La fecha y hora indicadas no son válidas.');
        }

        return $fecha->format('Y-m-d H:i:s');
    }

    if ($campo['type'] === 'select' && !array_key_exists($valor, $campo['options'])) {
        throw new InvalidArgumentException('La opción seleccionada no es válida para ' . $campo['label'] . '.');
    }

    if ($campo['type'] === 'foreign' && filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
        throw new InvalidArgumentException('Seleccione una opción válida para ' . $campo['label'] . '.');
    }

    if ($campo['type'] === 'password') {
        return password_hash($valor, PASSWORD_DEFAULT);
    }

    return $valor;
}

function procesar_campos(array $entidad, array $entrada, bool $edicion): array
{
    $datos = [];

    foreach ($entidad['fields'] as $columna => $campo) {
        if ($campo['type'] === 'password' && $edicion && ($entrada[$columna] ?? '') === '') {
            continue;
        }

        if (!empty($campo['default']) && ($entrada[$columna] ?? '') === '') {
            continue;
        }

        if (!array_key_exists($columna, $entrada)) {
            if ($campo['required'] && !($campo['type'] === 'password' && $edicion)) {
                throw new InvalidArgumentException('El campo ' . $campo['label'] . ' es obligatorio.');
            }

            continue;
        }

        $datos[$columna] = valor_campo($campo, $entrada[$columna]);
    }

    return $datos;
}

function opciones_campo(PDO $pdo, array $campo): array
{
    if ($campo['type'] === 'select') {
        return $campo['options'];
    }

    if ($campo['type'] !== 'foreign') {
        return [];
    }

    $consultas = [
        'areas_verdes' => ['id_area', "nombre"],
        'personal' => ['id_personal', "CONCAT(nombre, ' ', apellido)"],
    ];
    [$id, $nombre] = $consultas[$campo['source']];
    $stmt = $pdo->prepare("SELECT {$id}, {$nombre} AS etiqueta FROM {$campo['source']} ORDER BY etiqueta");
    $stmt->execute();

    $opciones = [];
    foreach ($stmt->fetchAll() as $fila) {
        $opciones[(string) $fila[$id]] = $fila['etiqueta'];
    }

    return $opciones;
}

function mostrar_campo(PDO $pdo, string $columna, array $campo, mixed $valor = '', bool $edicion = false): void
{
    $valor = (string) ($valor ?? '');
    if ($campo['type'] === 'datetime-local' && $valor !== '') {
        $valor = str_replace(' ', 'T', substr($valor, 0, 16));
    }

    echo '<p><label for="' . escapar($columna) . '">' . escapar($campo['label']) . '</label><br>';

    if ($campo['type'] === 'textarea') {
        echo '<textarea id="' . escapar($columna) . '" name="' . escapar($columna) . '"' . ($campo['required'] ? ' required' : '') . '>' . escapar($valor) . '</textarea>';
    } elseif ($campo['type'] === 'select' || $campo['type'] === 'foreign') {
        echo '<select id="' . escapar($columna) . '" name="' . escapar($columna) . '"' . ($campo['required'] ? ' required' : '') . '>';
        if (!$campo['required']) {
            echo '<option value="">-- Seleccione --</option>';
        }
        foreach (opciones_campo($pdo, $campo) as $opcion => $etiqueta) {
            echo '<option value="' . escapar((string) $opcion) . '"' . ((string) $opcion === $valor ? ' selected' : '') . '>' . escapar((string) $etiqueta) . '</option>';
        }
        echo '</select>';
    } else {
        $tipo = $campo['type'] === 'password' ? 'password' : $campo['type'];
        $atributos = ' type="' . escapar($tipo) . '" id="' . escapar($columna) . '" name="' . escapar($columna) . '"';
        if ($campo['type'] !== 'password' && $valor !== '') {
            $atributos .= ' value="' . escapar($valor) . '"';
        }
        if (isset($campo['max'])) {
            $atributos .= ' maxlength="' . (int) $campo['max'] . '"';
        }
        if (isset($campo['step'])) {
            $atributos .= ' step="' . escapar($campo['step']) . '"';
        }
        if ($campo['required'] && ($campo['type'] !== 'password' || !$edicion)) {
            $atributos .= ' required';
        }
        echo '<input' . $atributos . '>';
    }

    if ($campo['type'] === 'password') {
        echo '<br><small>Use una contraseña segura. Déjelo vacío al editar para conservar la actual.</small>';
    }

    echo '</p>';
}
