<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "registro_de_personas";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Error en la conexión: " . $conn->connect_error);
}
?>
