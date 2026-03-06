<?php
include 'Conexion.php';

$id = $_GET['id'];
$conn->query("DELETE FROM usuario WHERE id = $id");
header("Location: Index.php");
?>