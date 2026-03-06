<?php include 'Conexion.php'; ?>

<form method="post">
    <p><input type="text" name="nombre" placeholder="Ingrese su nombre"></p>
    <p><input type="email" name="email" placeholder="Ingrese su email"></p>
    <p><input type="number" name="edad" placeholder="Ingrese su edad"></p>
    <p><button type="submit">Registrarse</button></p>
</form>
<h2>Usuarios registrados</h2>
<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $nombre = $_POST["nombre"];
    $email = $_POST["email"];
    $edad = $_POST["edad"];

    $stmt = $conn->prepare("INSERT INTO usuario (nombre, correo, edad) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nombre, $email, $edad);
    $stmt->execute();
    $stmt->close();
}


$result = $conn->query("SELECT * FROM usuario");
    while ($row = $result->fetch_assoc()) {
        echo $row['nombre'] . " - " . $row['correo'] . " - " . $row['edad'] . " <a href='Edit.php?id=" . $row['id'] . 
        "'>Editar</a> <a href='Borrar.php?id=" . $row['id'] .  "'>Eliminar</a><br>";
    }
    $result->close();

$conn->close(); 
?>

