<?php
session_start(); //Se inicia sesión para acceder a los datos del usuario
require_once "../datos/conexion.php"; //Archivo de conexión a base de datos

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    die("Acceso denegado"); //Comprobamos si es administrador, si no, se bloquea el acceso
}

$id = $_GET['id']; //Recoge el id del artículo desde la URL con GET

$stmt = $conexion->prepare("SELECT * FROM articulos WHERE id_articulo=:id"); //Consulta para obtener datos del artículo
$stmt->bindParam(':id', $id);
$stmt->execute();
$articulo = $stmt->fetch(PDO::FETCH_ASSOC); //Guarda artículo en un array

if (isset($_POST['guardar'])) { //Recogemos nuevos datos del fomrulario
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];

    $sql = "UPDATE articulos SET nombre=:nombre, precio=:precio, stock=:stock
            WHERE id_articulo=:id"; //Consulta SQL para actualizar el artículo
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':precio', $precio);
    $stmt->bindParam(':stock', $stock);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    header("Location: admin_articulos.php"); //Redirección a la página de gestión de artículos
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Artículo - Nova Runners</title>
    <link rel="stylesheet" href="../css/style.css"> 
</head>
<body class="pag-formulario"> <header>
        <h1>Editar Producto</h1>
        <nav>
            <a href="admin_articulos.php">Volver a Gestión</a>
        </nav>
    </header>

    <div class="confirmacion-container"> <form method="post">
            <h3>Actualizar Datos</h3>
            
            <label>Nombre del Artículo</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($articulo['nombre']) ?>" required>

            <label>Precio (€)</label>
            <input type="number" step="0.01" name="precio" value="<?= $articulo['precio'] ?>" required>

            <label>Stock Disponible</label>
            <input type="number" name="stock" value="<?= $articulo['stock'] ?>" required>

            <button type="submit" name="guardar">Guardar Cambios</button>
            
            <div style="text-align: center; margin-top: 15px;">
                <a href="admin_articulos.php" style="color: #4a5568; text-decoration: none; font-size: 0.9rem;">Cancelar</a>
            </div>
        </form>
    </div>

</body>
</html>