<?php
/* Catálogos y validación compartidos por historia_nueva.php y historia_editar.php */

function cargar_catalogos($pdo) {
    return [
        'prioridades' => $pdo->query("SELECT id_prioridad, nombre FROM prioridad ORDER BY nivel")->fetchAll(),
        'usuarios'    => $pdo->query("SELECT id_usuario, nombre FROM usuario WHERE activo = 1 ORDER BY nombre")->fetchAll(),
        // Solo los estados del tablero que se pueden elegir a mano; "Desplegado" exige la autorización del líder
        'estados'     => $pdo->query("SELECT id_estado, nombre FROM estado WHERE orden <= 3 ORDER BY orden")->fetchAll(),
    ];
}

/**
 * Valida los datos del formulario (mismos límites que el .sql: título 150, descripción TEXT).
 * $fechaOriginal permite conservar una fecha ya vencida al editar.
 */
function validar_historia(array $d, array $cat, $esEdicion, $fechaOriginal = null, $estadoActual = null) {
    $err = [];
    $len = fn($t) => mb_strlen($t);

    if ($d['titulo'] === '') { $err[] = 'El título es obligatorio.'; }
    elseif ($len($d['titulo']) < 5 || $len($d['titulo']) > 150) { $err[] = 'El título debe tener entre 5 y 150 caracteres.'; }

    if ($d['descripcion'] === '') { $err[] = 'La descripción es obligatoria.'; }
    elseif ($len($d['descripcion']) < 10 || $len($d['descripcion']) > 2000) { $err[] = 'La descripción debe tener entre 10 y 2000 caracteres.'; }

    $idsPrio = array_map('intval', array_column($cat['prioridades'], 'id_prioridad'));
    if (filter_var($d['id_prioridad'], FILTER_VALIDATE_INT) === false || !in_array((int)$d['id_prioridad'], $idsPrio, true)) {
        $err[] = 'Seleccione una prioridad válida.';
    }

    $idsUsu = array_map('intval', array_column($cat['usuarios'], 'id_usuario'));
    if ($d['id_responsable'] !== '' && (filter_var($d['id_responsable'], FILTER_VALIDATE_INT) === false || !in_array((int)$d['id_responsable'], $idsUsu, true))) {
        $err[] = 'El responsable seleccionado no es válido.';
    }

    if ($esEdicion && (int)$estadoActual !== 4) {
        $idsEst = array_map('intval', array_column($cat['estados'], 'id_estado'));
        if (filter_var($d['id_estado'], FILTER_VALIDATE_INT) === false || !in_array((int)$d['id_estado'], $idsEst, true)) {
            $err[] = 'Seleccione un estado válido (el paso a Desplegado requiere la autorización del líder).';
        }
    }

    if ($d['fecha_limite'] !== '') {
        $f = DateTime::createFromFormat('Y-m-d', $d['fecha_limite']);
        if (!$f || $f->format('Y-m-d') !== $d['fecha_limite']) {
            $err[] = 'La fecha límite no tiene un formato válido.';
        } elseif ($d['fecha_limite'] < date('Y-m-d') && $d['fecha_limite'] !== $fechaOriginal) {
            $err[] = 'La fecha límite no puede ser anterior a hoy.';
        }
    }
    return $err;
}

/* Lee los campos del formulario desde $_POST */
function leer_post_historia() {
    $d = ['titulo' => '', 'descripcion' => '', 'id_prioridad' => '', 'id_responsable' => '', 'id_estado' => '', 'fecha_limite' => ''];
    foreach ($d as $campo => $v) { $d[$campo] = trim($_POST[$campo] ?? ''); }
    return $d;
}
