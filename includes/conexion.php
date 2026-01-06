<?php
$host = "localhost";
$user = "root";
$pass = ""; // Contraseña vacía por defecto en XAMPP
$db = "marvannss_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>