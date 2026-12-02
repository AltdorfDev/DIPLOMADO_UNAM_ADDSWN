<?php
// Nodo 3.1 Lista de historias (READ) con filtros y paginación
require_once __DIR__ . '/includes/auth.php';
requerir_login();
requerir_permiso('VER_TABLERO');

const POR_PAGINA = 10;
$fEstado = filter_input(INPUT_GET, 'estado', FILTER_VALIDATE_INT) ?: 0;
$fPrio   = filter_input(INPUT_GET, 'prioridad', FILTER_VALIDATE_INT) ?: 0;
$pagina  = max(1, (int)(filter_input(INPUT_GET, 'p', FILTER_VALIDATE_INT) ?: 1));

$error = '';
$historias = [];
$total = 0;
try {
    $estados = $pdo->query("SELECT id_estado, nombre FROM estado ORDER BY orden")->fetchAll();
    $prioridades = $pdo->query("SELECT id_prioridad, nombre FROM prioridad ORDER BY nivel")->fetchAll();

    $where = []; $par = [];
    if ($fEstado) { $where[] = 'h.id_estado = :est';       $par[':est'] = $fEstado; }
    if ($fPrio)   { $where[] = 'h.id_prioridad = :prio';   $par[':prio'] = $fPrio; }
    $cond = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $c = $pdo->prepare("SELECT COUNT(*) FROM historia_usuario h $cond");
    $c->execute($par);
    $total = (int)$c->fetchColumn();
    $paginas = max(1, (int)ceil($total / POR_PAGINA));
    $pagina = min($pagina, $paginas);

    $st = $pdo->prepare("SELECT h.id_historia, h.titulo, e.nombre AS estado, p.nombre AS prioridad,
                                u.nombre AS responsable, h.fecha_limite, v.alerta
                         FROM historia_usuario h
                         JOIN estado e    ON e.id_estado = h.id_estado
                         JOIN prioridad p ON p.id_prioridad = h.id_prioridad
                         LEFT JOIN usuario u ON u.id_usuario = h.id_responsable
                         JOIN v_tablero v ON v.id_historia = h.id_historia
                         $cond
                         ORDER BY h.id_historia DESC
                         LIMIT :lim OFFSET :off");
    foreach ($par as $k => $v) { $st->bindValue($k, $v, PDO::PARAM_INT); }
    $st->bindValue(':lim', POR_PAGINA, PDO::PARAM_INT);
    $st->bindValue(':off', ($pagina - 1) * POR_PAGINA, PDO::PARAM_INT);
    $st->execute();
    $historias = $st->fetchAll();
} catch (PDOException $ex) {
    error_log('Error al consultar historias: ' . $ex->getMessage());
    $error = 'No fue posible consultar las historias de usuario.';
    $paginas = 1;
}

$qs = fn($p) => 'historias.php?' . http_build_query(['estado' => $fEstado ?: '', 'prioridad' => $fPrio ?: '', 'p' => $p]);

$titulo = 'Historias de usuario';
$activo = 'historias';
include __DIR__ . '/includes/encabezado.php';
?>
<div class="ruta">Inicio &gt; Historias de usuario</div>
<div class="barra">
    <h2>Historias de usuario</h2>
    <?php if (tiene_permiso('EDITAR_HISTORIA')): ?><a class="boton" href="historia_nueva.php">+ Nueva historia</a><?php endif; ?>
</div>
<?php if ($error): ?><div class="mensaje error"><?= e($error) ?></div><?php endif; ?>

<form class="filtros" method="get">
    <select name="estado"><option value="">Todos los estados</option>
        <?php foreach ($estados ?? [] as $es): ?><option value="<?= (int)$es['id_estado'] ?>" <?= $fEstado == $es['id_estado'] ? 'selected' : '' ?>><?= e($es['nombre']) ?></option><?php endforeach; ?>
    </select>
    <select name="prioridad"><option value="">Todas las prioridades</option>
        <?php foreach ($prioridades ?? [] as $p): ?><option value="<?= (int)$p['id_prioridad'] ?>" <?= $fPrio == $p['id_prioridad'] ? 'selected' : '' ?>><?= e($p['nombre']) ?></option><?php endforeach; ?>
    </select>
    <button class="boton" type="submit">Filtrar</button>
    <a class="boton secundario" href="historias.php">Limpiar</a>
</form>

<div class="tarjeta tabla-contenedor">
    <table>
        <thead><tr><th>ID</th><th>Título</th><th>Responsable</th><th>Prioridad</th><th>Estado</th><th>Fecha límite</th><th>Alerta</th><th>Acciones</th></tr></thead>
        <tbody>
        <?php if (!$historias): ?>
            <tr><td colspan="8">No hay historias que coincidan.</td></tr>
        <?php else: foreach ($historias as $h): ?>
            <tr>
                <td>HU-<?= (int)$h['id_historia'] ?></td>
                <td><?= e($h['titulo']) ?></td>
                <td><?= $h['responsable'] ? e($h['responsable']) : 'Sin asignar' ?></td>
                <td><?= e($h['prioridad']) ?></td>
                <td><?= e($h['estado']) ?></td>
                <td><?= $h['fecha_limite'] ? e(date('d/m/Y', strtotime($h['fecha_limite']))) : '—' ?></td>
                <td><span class="marca <?= e($h['alerta']) ?>"></span><?= e($h['alerta']) ?></td>
                <td class="celda-acciones">
                    <a href="historia_ver.php?id=<?= (int)$h['id_historia'] ?>">Ver</a>
                    <?php if (tiene_permiso('EDITAR_HISTORIA')): ?> · <a href="historia_editar.php?id=<?= (int)$h['id_historia'] ?>">Editar</a><?php endif; ?>
                    <?php if (tiene_permiso('ELIMINAR_HISTORIA')): ?> · <a class="peligro" href="historia_eliminar.php?id=<?= (int)$h['id_historia'] ?>">Eliminar</a><?php endif; ?>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
    <p class="leyenda">Total: <?= $total ?> historias · Página <?= $pagina ?> de <?= $paginas ?? 1 ?>.
        <?php if ($pagina > 1): ?><a href="<?= e($qs($pagina - 1)) ?>">&lt; Anterior</a><?php endif; ?>
        <?php if (($paginas ?? 1) > $pagina): ?> <a href="<?= e($qs($pagina + 1)) ?>">Siguiente &gt;</a><?php endif; ?>
    </p>
</div>
<?php include __DIR__ . '/includes/pie.php'; ?>
