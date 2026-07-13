<?php
// Conexión independiente para Ejercicio 3 (Base de datos: sitio_contacto)
$host = "localhost";
$user = "root";
$password = "";
$database = "sitio_contacto";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Error crítico de conexión (Ejercicio 3): " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
