<?php
// Configuración de conexión a la base de datos
session_start();

$db_host = 'localhost';
$db_name = 'reservaciones_db';
$db_user = 'root';
$db_pass = ''; // XAMPP por defecto no tiene contraseña en root

try {
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("Error al conectar con la base de datos: " . $e->getMessage());
}
