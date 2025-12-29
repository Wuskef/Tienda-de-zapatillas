<?php
session_start(); // Iniciamos la sesión para poder usar variables de sesión
require_once "../datos/conexion.php"; // Archivo de conexión a la base de datos

//Formulario para agregar un usuario
if (isset($_POST['agregar_usuario'])) {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Encriptación la contraseña para más seguridad
    $rol = $_POST['rol'];

    $sql = "INSERT INTO usuarios (nombre, email, password, rol) 
            VALUES (:nombre, :email, :password, :rol)"; // Consulta SQL para insertar un nuevo usuario
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $password);
    $stmt->bindParam(':rol', $rol);
    $stmt->execute(); //Se ejecuta la consulta

    echo "<p style='color:green;'>Usuario agregado correctamente.</p>";  // Mensaje de confirmación
}


if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
  die("Acceso denegado. Solo administradores."); // Comprobamos que el usuario tenga rol de administrador 
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administración de usuarios</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h2>Panel de Administración de Usuarios</h2>
<h3>Agregar nuevo usuario</h3>

<form method="post">
    <label>Nombre *</label>
    <input type="text" name="nombre" required>

    <label>Email *</label>
    <input type="email" name="email" required>

    <label>Contraseña *</label>
    <input type="password" name="password" required>

    <label>Rol *</label>
    <select name="rol" required>
        <option value="cliente">Cliente</option>
        <option value="admin">Admin</option>
    </select>

    <button type="submit" name="agregar_usuario">Agregar usuario</button>
</form>
<?php

// Esta parte de PHP es para traer usuarios y mostrarlos en tabla
$sql = "SELECT id_usuario, nombre, email, rol FROM usuarios"; // Consulta para obtener todos los usuarios de la base de datos
$stmt = $conexion->prepare($sql);
$stmt->execute();
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC); // Guardamos los usuarios en un array asociativo
?>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Rol</th>
        <th>Acciones</th>
    </tr>
    <?php foreach($usuarios as $usuario): ?>
    <tr>
        <td><?= $usuario['id_usuario'] ?></td>
        <td><?= $usuario['nombre'] ?></td>
        <td><?= $usuario['email'] ?></td>
        <td><?= $usuario['rol'] ?></td>
        <td>
            <a href="admin_editar.php?id=<?= $usuario['id_usuario'] ?>">Editar</a> |
            <a href="admin_eliminar.php?id=<?= $usuario['id_usuario'] ?>">Eliminar</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<div style="margin-top: 20px; margin-bottom: 30px; text-align: center;">
    <a href="index.php" class="btn">⬅ Volver al inicio</a>
</div>

</body>
</html>
