<?php
include "conectar.php";

$id = $_GET['id'];
$conn->query("DELETE FROM tabla WHERE id = $id");
header("Location: index.php");

?>