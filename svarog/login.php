<?php
require_once __DIR__ . '/includes/auth.php';

if (usuario_actual()) { redirigir('index.php'); }

$error = '';
$correo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $clave  = $_POST['clave'] ?? '';

    if (!csrf_valido()) {
        $error = 'La sesión del formulario no es válida. Recargue la página e intente de nuevo.';
    } elseif ($correo === '' || $clave === '') {
        $error = 'Escriba su correo y su contraseña.';
    } else {
        try {
            $st = $pdo->prepare("SELECT u.id_usuario, u.nombre, u.contrasena_hash, u.id_rol,
                                        u.debe_cambiar_contrasena, r.nombre AS rol
                                 FROM usuario u
                                 JOIN rol r ON r.id_rol = u.id_rol
                                 WHERE u.correo = :correo AND u.activo = 1");
            $st->execute([':correo' => $correo]);
            $usr = $st->fetch();

            if ($usr && password_verify($clave, $usr['contrasena_hash'])) {
                session_regenerate_id(true);
                $_SESSION['id_usuario']       = (int)$usr['id_usuario'];
                $_SESSION['nombre']           = $usr['nombre'];
                $_SESSION['rol']              = $usr['rol'];
                $_SESSION['debe_cambiar']     = (int)$usr['debe_cambiar_contrasena'] === 1;
                $_SESSION['ultima_actividad'] = time();
                $_SESSION['token']            = bin2hex(random_bytes(16));

                $pm = $pdo->prepare("SELECT p.clave FROM rol_permiso rp
                                     JOIN permiso p ON p.id_permiso = rp.id_permiso
                                     WHERE rp.id_rol = :rol");
                $pm->execute([':rol' => $usr['id_rol']]);
                $_SESSION['permisos'] = $pm->fetchAll(PDO::FETCH_COLUMN);

                $pdo->prepare("UPDATE usuario SET ultimo_acceso = NOW() WHERE id_usuario = :id")
                    ->execute([':id' => $usr['id_usuario']]);
                bitacora($pdo, 'INICIAR_SESION', 'usuario', $usr['id_usuario'], 'Inicio de sesión');

                redirigir($_SESSION['debe_cambiar'] ? 'cambiar_contrasena.php' : 'index.php');
            }
            // Mensaje genérico: no revela si el correo existe
            $error = 'Correo o contraseña incorrectos, o usuario desactivado.';
        } catch (PDOException $ex) {
            error_log('Error de inicio de sesión: ' . $ex->getMessage());
            $error = 'No fue posible iniciar sesión por un error del sistema. Intente de nuevo.';
        }
    }
}

$titulo = 'Iniciar sesión';
$sinMenu = true;
include __DIR__ . '/includes/encabezado.php';
?>
<div class="login-caja tarjeta">
    <h2>Iniciar sesión</h2>
    <p class="ayuda">Ingrese con su correo y contraseña.</p>
    <?php if ($error): ?><div class="mensaje error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" autocomplete="off">
        <input type="hidden" name="token" value="<?= e(csrf_token()) ?>">
        <label for="correo">Correo electrónico</label>
        <input type="text" id="correo" name="correo" maxlength="120" value="<?= e($correo) ?>" required>
        <label for="clave">Contraseña</label>
        <input type="password" id="clave" name="clave" required>
        <div class="acciones"><button class="boton" type="submit">Entrar</button></div>
    </form>
</div>
<?php include __DIR__ . '/includes/pie.php'; ?>
