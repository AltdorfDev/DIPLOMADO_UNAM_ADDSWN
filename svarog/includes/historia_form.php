<?php
/* Formulario común. Variables: $datos, $cat, $errores, $textoBoton, $editando, $estadoActual */
?>
<?php if ($errores): ?>
    <div class="mensaje error">
        <strong>No se guardó la historia. Corrija lo siguiente:</strong>
        <ul><?php foreach ($errores as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form class="tarjeta" method="post" novalidate>
    <input type="hidden" name="token" value="<?= e(csrf_token()) ?>">

    <label for="titulo">Título * <span class="ayuda">(5 a 150 caracteres)</span></label>
    <input type="text" id="titulo" name="titulo" maxlength="150" value="<?= e($datos['titulo']) ?>">

    <label for="descripcion">Descripción * <span class="ayuda">(10 a 2000 caracteres)</span></label>
    <textarea id="descripcion" name="descripcion" maxlength="2000"><?= e($datos['descripcion']) ?></textarea>

    <label for="id_prioridad">Prioridad *</label>
    <select id="id_prioridad" name="id_prioridad">
        <option value="">Seleccionar…</option>
        <?php foreach ($cat['prioridades'] as $p): ?>
            <option value="<?= (int)$p['id_prioridad'] ?>" <?= (string)$datos['id_prioridad'] === (string)$p['id_prioridad'] ? 'selected' : '' ?>><?= e($p['nombre']) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="id_responsable">Responsable <span class="ayuda">(opcional)</span></label>
    <select id="id_responsable" name="id_responsable">
        <option value="">Sin asignar</option>
        <?php foreach ($cat['usuarios'] as $u2): ?>
            <option value="<?= (int)$u2['id_usuario'] ?>" <?= (string)$datos['id_responsable'] === (string)$u2['id_usuario'] ? 'selected' : '' ?>><?= e($u2['nombre']) ?></option>
        <?php endforeach; ?>
    </select>

    <?php if ($editando): ?>
        <label for="id_estado">Estado</label>
        <?php if ((int)$estadoActual === 4): ?>
            <input type="text" value="Desplegado" disabled>
            <span class="ayuda">Una historia desplegada ya no cambia de estado desde este formulario.</span>
        <?php else: ?>
            <select id="id_estado" name="id_estado">
                <?php foreach ($cat['estados'] as $es): ?>
                    <option value="<?= (int)$es['id_estado'] ?>" <?= (string)$datos['id_estado'] === (string)$es['id_estado'] ? 'selected' : '' ?>><?= e($es['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
            <span class="ayuda">El paso a Desplegado solo lo autoriza el líder de proyecto (módulo Despliegues).</span>
        <?php endif; ?>
    <?php endif; ?>

    <label for="fecha_limite">Fecha límite <span class="ayuda">(opcional)</span></label>
    <input type="date" id="fecha_limite" name="fecha_limite" value="<?= e($datos['fecha_limite']) ?>">

    <div class="acciones">
        <button class="boton" type="submit"><?= e($textoBoton) ?></button>
        <a class="boton secundario" href="historias.php">Cancelar</a>
    </div>
</form>
