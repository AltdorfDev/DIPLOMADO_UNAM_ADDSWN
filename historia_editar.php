<?php
// Nodo 3.4 Editar historia (READ del registro + UPDATE)
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/historias.php';
$u = requerir_login();
requerir_permiso('EDITAR_HISTORIA');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { flash('error', 'La historia solicitada no es válida.'); redirigir('historias.php'); }

$errores = [];
try {
    $cat = cargar_catalogos($pdo);
    $st = $pdo->prepare("SELECT id_historia, titulo, descripcion, id_prioridad, id_estado, id_responsable, fecha_limite
                         FROM historia_usuario WHERE id_historia = :id");
    $st->execute([':id' => $id]);
    $hist = $st->fetch();
} catch (PDOException $ex) {
    error_log('Error al cargar historia: ' . $ex->getMessage());
    die('No fue posible cargar la historia.');
}
if (!$hist) { flash('error', 'La historia solicitada no existe.'); redirigir('historias.php'); }

$estadoActual  = (int)$hist['id_estado'];
$fechaOriginal = $hist['fecha_limite'];
$datos = [
    'titulo' => $hist['titulo'], 'descripcion' => $hist['descripcion'],
    'id_prioridad' => $hist['id_prioridad'], 'id_responsable' => $hist['id_responsable'] ?? '',
    'id_estado' => $hist['id_estado'], 'fecha_limite' => $hist['fecha_limite'] ?? '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = leer_post_historia();
    if ($estadoActual === 4) { $datos['id_estado'] = '4'; }
    if (!csrf_valido()) { $errores[] = 'La sesión del formulario no es válida. Recargue la página e intente de nuevo.'; }
    $errores = array_merge($errores, validar_historia($datos, $cat, true, $fechaOriginal, $estadoActual));

    if (!$errores) {
        try {
            $up = $pdo->prepare("UPDATE historia_usuario
                                 SET titulo = :titulo, descripcion = :descripcion, id_prioridad = :prioridad,
                                     id_estado = :estado, id_responsable = :responsable, fecha_limite = :fecha
                                 WHERE id_historia = :id");
            $up->execute([
                ':titulo'      => $datos['titulo'],
                ':descripcion' => $datos['descripcion'],
                ':prioridad'   => (int)$datos['id_prioridad'],
                ':estado'      => (int)$datos['id_estado'],
                ':responsable' => $datos['id_responsable'] === '' ? null : (int)$datos['id_responsable'],
                ':fecha'       => $datos['fecha_limite'] === '' ? null : $datos['fecha_limite'],
                ':id'          => $id,
            ]);
            bitacora($pdo, 'EDITAR', 'historia_usuario', $id, 'Editó la historia ' . $datos['titulo']);
            if ((int)$datos['id_estado'] !== $estadoActual) {
                bitacora($pdo, 'MOVER_ESTADO', 'historia_usuario', $id, 'Cambió el estado de la historia HU-' . $id);
            }
            flash('exito', "La historia HU-$id se actualizó correctamente.");
            redirigir('historias.php');
        } catch (PDOException $ex) {
            error_log('Error al actualizar historia: ' . $ex->getMessage());
            $errores[] = 'No se pudo actualizar la historia por un error de la base de datos. Intente de nuevo.';
        }
    }
}

$titulo = 'Editar historia';
$activo = 'historias';
$editando = true; $textoBoton = 'Actualizar';
include __DIR__ . '/includes/encabezado.php';
?>
<div class="ruta">Inicio &gt; Historias &gt; Editar HU-<?= (int)$id ?></div>
<h2>Editar historia HU-<?= (int)$id ?></h2>
<?php include __DIR__ . '/includes/historia_form.php'; ?>
<?php include __DIR__ . '/includes/pie.php'; ?>
