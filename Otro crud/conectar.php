<?php
$server= "localhost";
$user= "root";
$contraeña = "";
$base = "caja";

$conn = new mysqli($server, $user, $contraeña, $base);

if ($conn->connect_error) {
    die("Error en la conexión: " . $conn->connect_error);
}
?>
