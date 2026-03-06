<?php include 'conectar.php'; ?>
<form method="post">
    <p><input type="text" name="nombre" placeholder="Ingrese su nombre" required></p>
    <p><input type="text" name="apellido" placeholder="Ingrese su apellido" required></p>
    <p><input type="number" name="edad" placeholder="Ingrese su edad"required></p>
    <p><select id="sangre" name="opciones" required>
    <option value="noaplica">No tengo sangre</option>
  <option value="A+">A+</option>
  <option value="A-">A-</option>
  <option value="B+">B+</option>
  <option value="B-">B-</option>
  <option value="AB+">AB+</option>
  <option value="AB-">AB-</option>
  <option value="O+">O+</option>
  <option value="O-">O-</option>
</select></p>
    <p><button type="submit">Registrarse</button></p>
</form>
<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $edad = $_POST["edad"];
    $sangre = $_POST["opciones"];

    $stmt = $conn->prepare("INSERT INTO tabla (nombre, apellido, edad, tipo_de_sangre ) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $apellido, $edad, $sangre);
    $stmt->execute();
    $stmt->close();
}

$result = $conn->query("SELECT * FROM tabla");
while ($row = $result-> fetch_assoc()){
    echo $row['nombre'] . " - " . $row['apellido'] . " - " . $row['edad'] . " - " . $row['tipo_de_sangre'] . " <a href='Editar.php?id=" . $row['id'] . 
    "'>Editar</a> <a href='delete.php?id=" . $row['id'] .  "'>Eliminar</a><br>";
}       
?>
 