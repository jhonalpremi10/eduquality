<?php
// inc/conexion.php

$host = "localhost";           // Para local siempre es localhost
$user = "root";                // Usuario por defecto de MySQL en XAMPP/WAMP
$password = "";                // Contraseña por defecto (vacía en XAMPP)
$dbname = "eduquality";        // Nombre de tu base de datos local

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->exec("SET NAMES 'utf8mb4'");
} catch (PDOException $e) {
    echo "Error de conexión. Por favor, inténtalo más tarde.";
    error_log("Error de conexión: " . $e->getMessage());
    exit;
}
?>



