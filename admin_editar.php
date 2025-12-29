<?php
require_once "../datos/conexion.php";
session_start();

//Para dar acceso solo a administradores
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    die("Acceso denegado. Solo administradores.");
}

// Para obtener el ID del usuario que se va a editar
if (!isset($_GET['id'])) {
    die("ID de usuario no especificado");
}
$id_usuario = $_GET['id'];

// Para ver datos actuales del usuario
$sql = "SELECT * FROM usuarios WHERE id_usuario = :id";
$stmt = $conexion->prepare($sql);
$stmt->bindParam(':id', $id_usuario);
$stmt->execute();
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    die("Usuario no encontrado");
}

// Actualiza los datos
if (isset($_POST['guardar'])) {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $rol = $_POST['rol'];

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql_update = "UPDATE usuarios SET nombre=:nombre, email=:email, rol=:rol, password=:password WHERE id_usuario=:id";
        $stmt = $conexion->prepare($sql_update);
        $stmt->bindParam(':password', $password);
    } else {
        $sql_update = "UPDATE usuarios SET nombre=:nombre, email=:email, rol=:rol WHERE id_usuario=:id";
        $stmt = $conexion->prepare($sql_update);
    }

    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':rol', $rol);
    $stmt->bindParam(':id', $id_usuario);
    $stmt->execute();

    echo "<p style='color:green;'>Usuario actualizado correctamente.</p>";

    // Actualizamos los datos para mostrar en el formulario
    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE id_usuario = :id");
    $stmt->bindParam(':id', $id_usuario);
    $stmt->execute();
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h2>Editar Usuario</h2>

<form method="post">
    <label>Nombre *</label>
    <input type="text" name="nombre" value="<?= $usuario['nombre'] ?>" required>

    <label>Email *</label>
    <input type="email" name="email" value="<?= $usuario['email'] ?>" required>

    <label>Contraseña (dejar en blanco si no quiere cambiar)</label>
    <input type="password" name="password">

    <label>Rol *</label>
    <select name="rol" required>
        <option value="cliente" <?= $usuario['rol']=='cliente' ? 'selected' : '' ?>>Cliente</option>
        <option value="admin" <?= $usuario['rol']=='admin' ? 'selected' : '' ?>>Admin</option>
    </select>

    <button type="submit" name="guardar">Guardar cambios</button>
</form>

<p><a class="btn" href="admin_usuario.php">Volver al panel de usuarios</a></p>
</body>
</html>
