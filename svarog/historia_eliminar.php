<?php
// Nodo 3.4 Eliminar historia (DELETE con confirmación previa)
require_once __DIR__ . '/includes/auth.php';
requerir_login();
requerir_permiso('ELIMINAR_HISTORIA');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) { flash('error', 'La historia solicitada no es válida.'); redirigir('historias.php'); }

try {
    $st = $pdo->prepare("SELECT id_historia, titulo FROM historia_usuario WHERE id_historia = :id");
    $st->execute([':id' => $id]);
    $h = $st->fetch();
} catch (PDOException $ex) {
    error_log('Error al buscar historia: ' . $ex->getMessage());
    die('No fue posible consultar la historia.');
}
if (!$h) { flash('error', 'La historia solicitada no existe.'); redirigir('historias.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        flash('error', 'La sesión del formulario no es válida. Intente de nuevo.');
        redirigir('historias.php');
    }
    try {
        $del = $pdo->prepare("DELETE FROM historia_usuario WHERE id_historia = :id");
        $del->execute([':id' => $id]);
        bitacora($pdo, 'ELIMINAR', 'historia_usuario', $id, 'Eliminó la historia ' . $h['titulo']);
        flash('exito', "La historia HU-$id se eliminó correctamente.");
    } catch (PDOException $ex) {
        error_log('Error al eliminar historia: ' . $ex->getMessage());
        // 23000: llave foránea RESTRICT (la historia ya forma parte de un despliegue)
        flash('error', $ex->getCode() === '23000'
            ? "No se puede eliminar HU-$id porque ya forma parte de un despliegue registrado."
            : 'No se pudo eliminar la historia por un error de la base de datos.');
    }
    redirigir('historias.php');
}

$titulo = 'Eliminar historia';
$activo = 'historias';
include __DIR__ . '/includes/encabezado.php';
?>
<div class="ruta">Inicio &gt; Historias &gt; Eliminar</div>
<div class="login-caja tarjeta">
    <h2>Eliminar historia</h2>
    <p>Esta acción no se puede deshacer. Se eliminará: <strong>HU-<?= (int)$h['id_historia'] ?> · <?= e($h['titulo']) ?></strong>, junto con sus comentarios, pruebas y archivos adjuntos.</p>
    <form method="post">
        <input type="hidden" name="token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="id" value="<?= (int)$h['id_historia'] ?>">
        <div class="acciones">
            <a class="boton secundario" href="historias.php">Cancelar</a>
            <button class="boton peligro-btn" type="submit">Eliminar</button>
        </div>
    </form>
</div>
<?php include __DIR__ . '/includes/pie.php'; ?>
