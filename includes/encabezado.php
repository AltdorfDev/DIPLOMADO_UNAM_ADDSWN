<?php
/* Variables esperadas: $titulo, $activo ('tablero'|'historias'|'nueva'), opcional $sinMenu */
$u = usuario_actual();
$flash = flash_leer();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titulo ?? 'SVAROG') ?> | SVAROG</title>
<link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<header>
    <h1>SVAROG <span>· Gestión de historias de usuario, pruebas y despliegues</span></h1>
</header>
<?php if ($u && empty($sinMenu)): ?>
<nav>
    <a class="<?= ($activo ?? '') === 'tablero' ? 'activo' : '' ?>" href="index.php">Tablero</a>
    <a class="<?= ($activo ?? '') === 'historias' ? 'activo' : '' ?>" href="historias.php">Historias</a>
    <?php if (tiene_permiso('EDITAR_HISTORIA')): ?>
        <a class="<?= ($activo ?? '') === 'nueva' ? 'activo' : '' ?>" href="historia_nueva.php">Nueva historia</a>
    <?php endif; ?>
    <span class="derecha"><?= e($u['nombre']) ?> (<?= e($u['rol']) ?>)
        · <a class="enlace-nav" href="cambiar_contrasena.php">Mi contraseña</a>
        · <a class="enlace-nav" href="logout.php">Cerrar sesión</a></span>
</nav>
<?php endif; ?>
<main>
<?php if ($flash): ?>
    <div class="mensaje <?= $flash['tipo'] === 'exito' ? 'exito' : 'error' ?>"><?= e($flash['texto']) ?></div>
<?php endif; ?>
