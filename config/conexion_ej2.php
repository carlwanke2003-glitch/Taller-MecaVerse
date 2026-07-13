<?php
// Conexión independiente para Ejercicio 2 (Base de datos: tienda_web)
$host = "localhost";
$user = "root";
$password = "";
$database = "tienda_web";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Error crítico de conexión (Ejercicio 2): " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
