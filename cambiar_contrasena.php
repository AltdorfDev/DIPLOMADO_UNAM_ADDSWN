<?php
require_once __DIR__ . '/includes/auth.php';
$u = requerir_login(true);          // permite entrar aunque la contraseña esté pendiente de cambio
$primerAcceso = $u['cambiar'];      // nodo 1.2 (primer acceso) o 8.2 (cambio voluntario)
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $actual = $_POST['actual'] ?? '';
    $nueva  = $_POST['nueva'] ?? '';
    $conf   = $_POST['confirmar'] ?? '';

    if (!csrf_valido()) { $errores[] = 'La sesión del formulario no es válida. Recargue la página.'; }

    try {
        $st = $pdo->prepare("SELECT contrasena_hash FROM usuario WHERE id_usuario = :id");
        $st->execute([':id' => $u['id']]);
        $hash = $st->fetchColumn();

        if (!$primerAcceso && !password_verify($actual, (string)$hash)) { $errores[] = 'La contraseña actual no es correcta.'; }
        if (mb_strlen($nueva) < 8)                 { $errores[] = 'La nueva contraseña debe tener mínimo 8 caracteres.'; }
        if (!preg_match('/[A-Z]/', $nueva) || !preg_match('/[0-9]/', $nueva)) { $errores[] = 'Debe incluir al menos una mayúscula y un número.'; }
        if ($nueva !== $conf)                      { $errores[] = 'La confirmación no coincide con la nueva contraseña.'; }
        if ($nueva !== '' && password_verify($nueva, (string)$hash)) { $errores[] = 'La nueva contraseña debe ser distinta de la actual.'; }

        if (!$errores) {
            $pdo->prepare("UPDATE usuario SET contrasena_hash = :h, debe_cambiar_contrasena = 0 WHERE id_usuario = :id")
                ->execute([':h' => password_hash($nueva, PASSWORD_DEFAULT), ':id' => $u['id']]);
            bitacora($pdo, 'CAMBIAR_CLAVE', 'usuario', $u['id'], 'Cambio de contraseña');
            $_SESSION['debe_cambiar'] = false;
            flash('exito', 'La contraseña se actualizó correctamente.');
            redirigir('index.php');
        }
    } catch (PDOException $ex) {
        error_log('Error al cambiar contraseña: ' . $ex->getMessage());
        $errores[] = 'No se pudo actualizar la contraseña por un error del sistema.';
    }
}

$titulo = $primerAcceso ? 'Primer acceso' : 'Cambiar contraseña';
$sinMenu = $primerAcceso;
$activo = '';
include __DIR__ . '/includes/encabezado.php';
?>
<div class="login-caja tarjeta">
    <h2><?= $primerAcceso ? 'Primer acceso' : 'Cambiar contraseña' ?></h2>
    <?php if ($primerAcceso): ?><p class="ayuda">Cambie su contraseña para continuar.</p><?php endif; ?>
    <?php if ($errores): ?>
        <div class="mensaje error"><ul><?php foreach ($errores as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <form method="post" autocomplete="off">
        <input type="hidden" name="token" value="<?= e(csrf_token()) ?>">
        <?php if (!$primerAcceso): ?>
            <label for="actual">Contraseña actual *</label>
            <input type="password" id="actual" name="actual" required>
        <?php endif; ?>
        <label for="nueva">Nueva contraseña *</label>
        <input type="password" id="nueva" name="nueva" required>
        <label for="confirmar">Confirmar contraseña *</label>
        <input type="password" id="confirmar" name="confirmar" required>
        <p class="ayuda">Mínimo 8 caracteres, una mayúscula y un número.</p>
        <div class="acciones">
            <button class="boton" type="submit">Guardar y continuar</button>
            <?php if (!$primerAcceso): ?><a class="boton secundario" href="index.php">Cancelar</a><?php endif; ?>
        </div>
    </form>
</div>
<?php include __DIR__ . '/includes/pie.php'; ?>
