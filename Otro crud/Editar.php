<?php
include 'conectar.php';

if ($_SERVER['REQUEST_METHOD'] === "GET" && isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']); 
    $stmt = $conn->prepare("SELECT * FROM tabla WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if (!$user) {
        die("Error: No se encontró el usuario con ID válido.");
    }
?>
    <form method="post">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($user['id']); ?>">
        <p><input type="text" name="nombre" value="<?php echo htmlspecialchars($user['nombre']); ?>" placeholder="Ingrese su nombre" required></p>
        <p><input type="text" name="apellido" value="<?php echo htmlspecialchars($user['apellido']); ?>" placeholder="Ingrese su apellido" required></p>
        <p><input type="number" name="edad" value="<?php echo htmlspecialchars($user['edad']); ?>" placeholder="Ingrese su edad" required></p>
        <p>
            <select name="tipo_de_sangre" required>
                <option value="noaplica" <?= $user['tipo_de_sangre'] == 'noaplica' ? 'selected' : ''; ?>>No tengo sangre</option>
                <option value="A+" <?= $user['tipo_de_sangre'] == 'A+' ? 'selected' : ''; ?>>A+</option>
                <option value="A-" <?= $user['tipo_de_sangre'] == 'A-' ? 'selected' : ''; ?>>A-</option>
                <option value="B+" <?= $user['tipo_de_sangre'] == 'B+' ? 'selected' : ''; ?>>B+</option>
                <option value="B-" <?= $user['tipo_de_sangre'] == 'B-' ? 'selected' : ''; ?>>B-</option>
                <option value="AB+" <?= $user['tipo_de_sangre'] == 'AB+' ? 'selected' : ''; ?>>AB+</option>
                <option value="AB-" <?= $user['tipo_de_sangre'] == 'AB-' ? 'selected' : ''; ?>>AB-</option>
                <option value="O+" <?= $user['tipo_de_sangre'] == 'O+' ? 'selected' : ''; ?>>O+</option>
                <option value="O-" <?= $user['tipo_de_sangre'] == 'O-' ? 'selected' : ''; ?>>O-</option>
            </select>
        </p>
        <p><button type="submit">Actualizar</button></p>
    </form>

<?php

}

if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['id'], $_POST['nombre'], $_POST['apellido'], $_POST['edad'], $_POST['tipo_de_sangre'])) {
    $id = filter_var($_POST['id'], FILTER_VALIDATE_INT);
    $nombre = htmlspecialchars(trim($_POST['nombre']));
    $apellido = htmlspecialchars(trim($_POST['apellido']));
    $edad = filter_var($_POST['edad'], FILTER_VALIDATE_INT);
    $tipo_de_sangre = htmlspecialchars($_POST['tipo_de_sangre']);

    if ($id !== false && $nombre && $apellido && $edad !== false && $tipo_de_sangre) {
        $stmt = $conn->prepare("UPDATE tabla SET nombre = ?, apellido = ?, edad = ?, tipo_de_sangre = ? WHERE id = ?");
        $stmt->bind_param("ssisi", $nombre, $apellido, $edad, $tipo_de_sangre, $id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: index.php");
    exit();
}
?>
