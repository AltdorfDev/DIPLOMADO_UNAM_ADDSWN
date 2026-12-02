<?php
$servidor = 'localhost';
$baseDatos = 'gestor_historias';
$usuarioBd = 'root'; $claveBd = 'admin'; // usuario: root, contraseña: admin

$dsn = "mysql:host=$servidor;dbname=$baseDatos;charset=utf8mb4";

$opciones = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $usuarioBd, $claveBd, $opciones);
} catch (PDOException $e) {
    error_log('Error de conexión: ' . $e->getMessage());
    http_response_code(500);
    die('No fue posible conectar con la base de datos. Verifique que MySQL esté iniciado en XAMPP y que gestor_historias exista.');
}
?>
