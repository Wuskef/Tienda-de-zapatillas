<?php
session_start(); //Inicia la sesión
require_once "../datos/conexion.php"; //Para la conexión a la base de datos

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') { //Con esto comprobamos que el usuario es admin, si no se deniega el acceso
    die("Acceso denegado");
}

if (isset($_POST['agregar'])) { //Formulario para agregar art
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];

    $sql = "INSERT INTO articulos (nombre, descripcion, precio, stock) 
            VALUES (:nombre, :descripcion, :precio, :stock)"; //Consulta a SQL para insertar un nuevo artículo
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':descripcion', $descripcion);
    $stmt->bindParam(':precio', $precio);
    $stmt->bindParam(':stock', $stock);
    $stmt->execute();

    echo "<p style='color:green;'>Artículo agregado</p>";
}

$stmt = $conexion->query("SELECT * FROM articulos"); //Para obtener todos los artíclos de la base de datos
$articulos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Artículos</title>
    <link rel="stylesheet" href="../css/style.css"> </head>
<body>
    <h2>Gestión de artículos</h2>

<form method="post">
    <input type="text" name="nombre" placeholder="Nombre" required><br>
    <textarea name="descripcion" placeholder="Descripción"></textarea><br>
    <input type="number" step="0.01" name="precio" placeholder="Precio" required><br>
    <input type="number" name="stock" placeholder="Stock" required><br>
    <button type="submit" name="agregar">Agregar artículo</button>
</form>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Precio</th>
        <th>Stock</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($articulos as $a): ?>
    <tr>
        <td><?= $a['id_articulo'] ?></td>
        <td><?= $a['nombre'] ?></td>
        <td><?= $a['precio'] ?> €</td>
        <td><?= $a['stock'] ?></td>
        <td> 
            <a href="admin_editar_articulo.php?id=<?= $a['id_articulo'] ?>" class="btn-edit">Editar</a> 
            <a href="admin_eliminar_articulo.php?id=<?= $a['id_articulo'] ?>" class="btn-delete">Eliminar</a>
        </td>
    </tr>
    <?php endforeach; ?> 
</table>
</body> 
<p><a class="btn" href="index.php">Volver</a></p>
</html>

