<?php
require_once __DIR__ . '/includes/auth.php';
requerir_login(true);

// Nodo 8.3: confirmación y cierre de sesión
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valido()) {
    bitacora($pdo, 'CERRAR_SESION', 'usuario', $_SESSION['id_usuario'], 'Cierre de sesión');
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
    session_start();
    flash('exito', 'Cerró su sesión correctamente.');
    redirigir('login.php');
}

$titulo = 'Cerrar sesión';
$activo = '';
include __DIR__ . '/includes/encabezado.php';
?>
<div class="login-caja tarjeta">
    <h2>Cerrar sesión</h2>
    <p>¿Desea cerrar su sesión?</p>
    <form method="post">
        <input type="hidden" name="token" value="<?= e(csrf_token()) ?>">
        <div class="acciones">
            <a class="boton secundario" href="index.php">Cancelar</a>
            <button class="boton" type="submit">Cerrar sesión</button>
        </div>
    </form>
</div>
<?php include __DIR__ . '/includes/pie.php'; ?>
