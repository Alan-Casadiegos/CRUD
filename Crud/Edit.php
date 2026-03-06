
<?php
include 'Conexion.php';

if($_SERVER['REQUEST_METHOD'] === "GET"){
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM usuario WHERE id = $id");
    $usuario = $result->fetch_assoc();
?>
    <form method="post">
    <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">
    <p><input type="text" name="nombre" value="<?php echo $usuario['nombre']; ?>" placeholder="Ingrese su nombre"></p>
    <p><input type="email" name="email" value="<?php echo $usuario['correo']; ?>" placeholder="Ingrese su email"></p>
    <p><input type="number" name="edad" value="<?php echo $usuario['edad']; ?>" placeholder="Ingrese su edad"></p>
    <p><button type="submit">Actualizar</button></p>
</form>
<?php
}else {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $edad = $_POST['edad'];

    $stmt = $conn->prepare("UPDATE usuario SET nombre = ?, correo = ?, edad = ? WHERE id = ?");
    $stmt->bind_param("sssi", $nombre, $email, $edad, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit();
}
?>