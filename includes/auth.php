<?php
/**
 * SVAROG · Núcleo de sesión, permisos y utilidades comunes.
 * Reutiliza la conexión PDO de la Actividad 6 (conexion.php, variable $pdo).
 */
require_once __DIR__ . '/../conexion.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

const TIEMPO_INACTIVIDAD = 1800; // 30 minutos

/* Escapa texto para HTML (protección contra XSS) */
function e($texto) {
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

function redirigir($url) {
    header('Location: ' . $url);
    exit;
}

/* Mensajes de una sola vez (éxito o error) que sobreviven a una redirección */
function flash($tipo, $texto) {
    $_SESSION['flash'] = ['tipo' => $tipo, 'texto' => $texto];
}
function flash_leer() {
    if (empty($_SESSION['flash'])) { return null; }
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $f;
}

/* Token CSRF */
function csrf_token() {
    if (empty($_SESSION['token'])) {
        $_SESSION['token'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['token'];
}
function csrf_valido() {
    return !empty($_SESSION['token']) && hash_equals($_SESSION['token'], $_POST['token'] ?? '');
}

/* Datos del usuario con sesión iniciada (o null) */
function usuario_actual() {
    if (empty($_SESSION['id_usuario'])) { return null; }
    if (isset($_SESSION['ultima_actividad']) && time() - $_SESSION['ultima_actividad'] > TIEMPO_INACTIVIDAD) {
        $_SESSION = [];
        session_destroy();
        session_start();
        flash('error', 'Su sesión expiró por inactividad. Inicie sesión de nuevo.');
        return null;
    }
    $_SESSION['ultima_actividad'] = time();
    return [
        'id'      => (int)$_SESSION['id_usuario'],
        'nombre'  => $_SESSION['nombre'],
        'rol'     => $_SESSION['rol'],
        'cambiar' => !empty($_SESSION['debe_cambiar']),
    ];
}

/* Protege una página: sin sesión se manda a login.php (nodo 1.0) */
function requerir_login($permitirPendiente = false) {
    $u = usuario_actual();
    if (!$u) { redirigir('login.php'); }
    if ($u['cambiar'] && !$permitirPendiente) { redirigir('cambiar_contrasena.php'); }
    return $u;
}

function tiene_permiso($clave) {
    return in_array($clave, $_SESSION['permisos'] ?? [], true);
}

function requerir_permiso($clave) {
    if (!tiene_permiso($clave)) {
        http_response_code(403);
        $titulo = 'Acceso restringido';
        $activo = '';
        include __DIR__ . '/encabezado.php';
        echo '<div class="mensaje error">Su rol no tiene permiso para realizar esta acción.</div>'
           . '<a class="boton secundario" href="index.php">Volver al tablero</a>';
        include __DIR__ . '/pie.php';
        exit;
    }
}

/* Registro en la bitácora de actividad (tabla bitacora) */
function bitacora($pdo, $accion, $entidad, $idEntidad, $detalle) {
    try {
        $st = $pdo->prepare("INSERT INTO bitacora (id_usuario, accion, entidad, id_entidad, detalle)
                             VALUES (:u, :a, :e, :i, :d)");
        $st->execute([
            ':u' => $_SESSION['id_usuario'],
            ':a' => $accion,
            ':e' => $entidad,
            ':i' => $idEntidad,
            ':d' => mb_substr($detalle, 0, 255),
        ]);
    } catch (PDOException $ex) {
        error_log('Error en bitácora: ' . $ex->getMessage());
    }
}
