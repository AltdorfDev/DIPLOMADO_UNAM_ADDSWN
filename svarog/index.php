<?php
// Nodo 2.0 Tablero (2.1 columnas de estado, 2.2 alertas por color)
require_once __DIR__ . '/includes/auth.php';
requerir_login();
requerir_permiso('VER_TABLERO');

$error = '';
$columnas = [];
try {
    $estados = $pdo->query("SELECT nombre, orden FROM estado WHERE orden <= 4 ORDER BY orden")->fetchAll();
    foreach ($estados as $es) { $columnas[$es['nombre']] = []; }
    $filas = $pdo->query("SELECT id_historia, titulo, estado, prioridad, responsable, fecha_limite, alerta
                          FROM v_tablero ORDER BY orden_estado, fecha_limite IS NULL, fecha_limite")->fetchAll();
    foreach ($filas as $f) {
        if (isset($columnas[$f['estado']])) { $columnas[$f['estado']][] = $f; }
    }
} catch (PDOException $ex) {
    error_log('Error al consultar el tablero: ' . $ex->getMessage());
    $error = 'No fue posible consultar el tablero.';
}

$titulo = 'Tablero';
$activo = 'tablero';
include __DIR__ . '/includes/encabezado.php';
?>
<div class="ruta">Inicio &gt; Tablero</div>
<div class="barra">
    <h2>Tablero</h2>
    <?php if (tiene_permiso('EDITAR_HISTORIA')): ?><a class="boton" href="historia_nueva.php">+ Nueva historia</a><?php endif; ?>
</div>
<?php if ($error): ?><div class="mensaje error"><?= e($error) ?></div><?php endif; ?>

<div class="tablero">
<?php foreach ($columnas as $nombre => $tarjetas): ?>
    <section class="columna">
        <h3><?= e($nombre) ?> (<?= count($tarjetas) ?>)</h3>
        <?php if (!$tarjetas): ?><p class="ayuda">Sin historias.</p><?php endif; ?>
        <?php foreach ($tarjetas as $t): ?>
            <a class="ficha borde-<?= e($t['alerta']) ?>" href="historia_ver.php?id=<?= (int)$t['id_historia'] ?>">
                <strong><span class="marca <?= e($t['alerta']) ?>"></span>HU-<?= (int)$t['id_historia'] ?> · <?= e($t['titulo']) ?></strong>
                <small><?= e($t['prioridad']) ?> · <?= $t['responsable'] ? e($t['responsable']) : 'Sin asignar' ?></small>
                <small>Límite: <?= $t['fecha_limite'] ? e(date('d/m/Y', strtotime($t['fecha_limite']))) : '—' ?></small>
            </a>
        <?php endforeach; ?>
    </section>
<?php endforeach; ?>
</div>
<p class="leyenda"><span class="marca Verde"></span>al día · <span class="marca Naranja"></span>por vencer · <span class="marca Rojo"></span>vencida o con la última prueba fallida.</p>
<?php include __DIR__ . '/includes/pie.php'; ?>
