<?php
// Configuración de conexión a la base de datos.
// Ajusta estos valores según tu entorno (Laragon, XAMPP, InfinityFree, etc.).
$host = "localhost";
$user = "root";
$pass = "";
$db   = "restaurante_tarea6";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
