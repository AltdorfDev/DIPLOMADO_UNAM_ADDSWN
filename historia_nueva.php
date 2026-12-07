<?php
// Nodo 3.2 Nueva historia (CREATE)
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/historias.php';
$u = requerir_login();
requerir_permiso('EDITAR_HISTORIA');

$errores = [];
$datos = ['titulo' => '', 'descripcion' => '', 'id_prioridad' => '', 'id_responsable' => '', 'id_estado' => '', 'fecha_limite' => ''];

try { $cat = cargar_catalogos($pdo); }
catch (PDOException $ex) { error_log('Catálogos: ' . $ex->getMessage()); die('No fue posible cargar los catálogos del formulario.'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = leer_post_historia();
    if (!csrf_valido()) { $errores[] = 'La sesión del formulario no es válida. Recargue la página e intente de nuevo.'; }
    $errores = array_merge($errores, validar_historia($datos, $cat, false));

    if (!$errores) {
        try {
            $st = $pdo->prepare("INSERT INTO historia_usuario
                    (titulo, descripcion, id_prioridad, id_estado, id_responsable, id_creador, fecha_limite)
                    VALUES (:titulo, :descripcion, :prioridad, 1, :responsable, :creador, :fecha)");
            $st->execute([
                ':titulo'      => $datos['titulo'],
                ':descripcion' => $datos['descripcion'],
                ':prioridad'   => (int)$datos['id_prioridad'],
                ':responsable' => $datos['id_responsable'] === '' ? null : (int)$datos['id_responsable'],
                ':creador'     => $u['id'],
                ':fecha'       => $datos['fecha_limite'] === '' ? null : $datos['fecha_limite'],
            ]);
            $id = (int)$pdo->lastInsertId();
            bitacora($pdo, 'CREAR', 'historia_usuario', $id, 'Creó la historia ' . $datos['titulo']);
            flash('exito', "La historia HU-$id se registró correctamente en el estado Backlog.");
            redirigir('historias.php');
        } catch (PDOException $ex) {
            error_log('Error al insertar historia: ' . $ex->getMessage());
            $errores[] = 'No se pudo guardar la historia por un error de la base de datos. Intente de nuevo.';
        }
    }
}

$titulo = 'Nueva historia';
$activo = 'nueva';
$editando = false; $estadoActual = null; $textoBoton = 'Guardar';
include __DIR__ . '/includes/encabezado.php';
?>
<div class="ruta">Inicio &gt; Historias &gt; Nueva historia</div>
<h2>Nueva historia de usuario</h2>
<?php include __DIR__ . '/includes/historia_form.php'; ?>
<?php include __DIR__ . '/includes/pie.php'; ?>
