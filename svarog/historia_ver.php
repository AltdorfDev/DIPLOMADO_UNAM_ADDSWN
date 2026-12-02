<?php
// Nodo 3.3 Detalle de la historia (READ de un registro)
require_once __DIR__ . '/includes/auth.php';
requerir_login();
requerir_permiso('VER_TABLERO');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { flash('error', 'La historia solicitada no es válida.'); redirigir('historias.php'); }

try {
    $st = $pdo->prepare("SELECT h.id_historia, h.titulo, h.descripcion, e.nombre AS estado, p.nombre AS prioridad,
                                r.nombre AS responsable, c.nombre AS creador, h.fecha_limite, h.fecha_creacion, v.alerta
                         FROM historia_usuario h
                         JOIN estado e    ON e.id_estado = h.id_estado
                         JOIN prioridad p ON p.id_prioridad = h.id_prioridad
                         JOIN usuario c   ON c.id_usuario = h.id_creador
                         LEFT JOIN usuario r ON r.id_usuario = h.id_responsable
                         JOIN v_tablero v ON v.id_historia = h.id_historia
                         WHERE h.id_historia = :id");
    $st->execute([':id' => $id]);
    $h = $st->fetch();
    if (!$h) { flash('error', 'La historia solicitada no existe.'); redirigir('historias.php'); }

    $cm = $pdo->prepare("SELECT u.nombre, c.texto, c.fecha FROM comentario c
                         JOIN usuario u ON u.id_usuario = c.id_usuario
                         WHERE c.id_historia = :id ORDER BY c.fecha");
    $cm->execute([':id' => $id]);
    $comentarios = $cm->fetchAll();

    $pr = $pdo->prepare("SELECT pr.resultado, pr.observaciones, pr.fecha_prueba, u.nombre FROM prueba pr
                         JOIN usuario u ON u.id_usuario = pr.id_usuario
                         WHERE pr.id_historia = :id ORDER BY pr.fecha_prueba DESC");
    $pr->execute([':id' => $id]);
    $pruebas = $pr->fetchAll();
} catch (PDOException $ex) {
    error_log('Error en detalle: ' . $ex->getMessage());
    die('No fue posible consultar la historia.');
}

$titulo = 'Detalle de la historia';
$activo = 'historias';
include __DIR__ . '/includes/encabezado.php';
?>
<div class="ruta">Inicio &gt; Historias &gt; Detalle</div>
<div class="barra">
    <h2>HU-<?= (int)$h['id_historia'] ?> · <?= e($h['titulo']) ?></h2>
    <a class="boton secundario" href="historias.php">&lt; Volver</a>
</div>
<div class="tarjeta">
    <p><?= nl2br(e($h['descripcion'])) ?></p>
    <p class="leyenda">
        <strong>Estado:</strong> <?= e($h['estado']) ?> ·
        <strong>Prioridad:</strong> <?= e($h['prioridad']) ?> ·
        <strong>Responsable:</strong> <?= $h['responsable'] ? e($h['responsable']) : 'Sin asignar' ?> ·
        <strong>Registrada por:</strong> <?= e($h['creador']) ?> ·
        <strong>Límite:</strong> <?= $h['fecha_limite'] ? e(date('d/m/Y', strtotime($h['fecha_limite']))) : '—' ?> ·
        <strong>Alerta:</strong> <span class="marca <?= e($h['alerta']) ?>"></span><?= e($h['alerta']) ?>
    </p>
    <div class="acciones">
        <?php if (tiene_permiso('EDITAR_HISTORIA')): ?><a class="boton" href="historia_editar.php?id=<?= (int)$h['id_historia'] ?>">Editar</a><?php endif; ?>
        <?php if (tiene_permiso('ELIMINAR_HISTORIA')): ?><a class="boton peligro-btn" href="historia_eliminar.php?id=<?= (int)$h['id_historia'] ?>">Eliminar</a><?php endif; ?>
    </div>
</div>

<h3>Pruebas (<?= count($pruebas) ?>)</h3>
<div class="tarjeta">
    <?php if (!$pruebas): ?><p class="ayuda">Aún no hay pruebas registradas.</p><?php endif; ?>
    <?php foreach ($pruebas as $p): ?>
        <p><span class="marca <?= $p['resultado'] === 'Exitosa' ? 'Verde' : 'Rojo' ?>"></span><strong><?= e($p['resultado']) ?></strong>
        · <?= e(date('d/m/Y H:i', strtotime($p['fecha_prueba']))) ?> · <?= e($p['nombre']) ?><br><?= e($p['observaciones']) ?></p>
    <?php endforeach; ?>
</div>

<h3>Comentarios (<?= count($comentarios) ?>)</h3>
<div class="tarjeta">
    <?php if (!$comentarios): ?><p class="ayuda">Aún no hay comentarios.</p><?php endif; ?>
    <?php foreach ($comentarios as $c): ?>
        <p><strong><?= e($c['nombre']) ?></strong> · <?= e(date('d/m/Y H:i', strtotime($c['fecha']))) ?><br><?= e($c['texto']) ?></p>
    <?php endforeach; ?>
</div>
<?php include __DIR__ . '/includes/pie.php'; ?>
