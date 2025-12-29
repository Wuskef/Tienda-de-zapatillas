<?php
session_start();
require_once "../datos/conexion.php";

// Agregar artículo
if (isset($_POST['agregar_articulo']) && $_SESSION['rol'] == 'admin') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];

    $imagen = NULL;
    if (!empty($_FILES['imagen']['name'])) {
        $imagen = $_FILES['imagen']['name'];
        move_uploaded_file($_FILES['imagen']['tmp_name'], "../img/" . $imagen);
    }

    $sql = "INSERT INTO articulos (nombre, descripcion, precio, stock, imagen)
            VALUES (:nombre, :descripcion, :precio, :stock, :imagen)";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':descripcion', $descripcion);
    $stmt->bindParam(':precio', $precio);
    $stmt->bindParam(':stock', $stock);
    $stmt->bindParam(':imagen', $imagen);
    $stmt->execute();

    header("Location: ver_articulos.php");
    exit;
}

// Eliminar artículo
if (isset($_GET['eliminar']) && $_SESSION['rol'] == 'admin') {
    $id = $_GET['eliminar'];
    $sql = "DELETE FROM articulos WHERE id_articulo = :id";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    header("Location: ver_articulos.php");
    exit;
}

// Traer todos los artículos
$sql = "SELECT * FROM articulos";
$stmt = $conexion->prepare($sql);
$stmt->execute();
$articulos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Artículos disponibles</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="pag-formulario">

<header>
    <h1>Catálogo de Zapatillas</h1>
    <nav>
        <a href="carrito.php" class="btn" style="padding: 8px 15px; font-size: 0.8rem;">🛒 Ver carrito</a>
        <a href="index.php?"  class="btn" style="padding: 8px 15px; font-size: 0.8rem;">Volver a la tienda</a>

    </nav>
</header>

<section class="ofertas">
    <h2>Nuestros Modelos</h2>

    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
        <h3>Agregar nuevo artículo</h3>
        <form method="post" enctype="multipart/form-data">
            <label>Nombre</label>
            <input type="text" name="nombre" required>

            <label>Descripción</label>
            <textarea name="descripcion"></textarea>

            <label>Precio</label>
            <input type="number" step="0.01" name="precio" required>

            <label>Stock</label>
            <input type="number" name="stock" required>

            <label>Imagen</label>
            <input type="file" name="imagen">

            <button type="submit" name="agregar_articulo">Agregar Artículo</button>
        </form>
        <hr>
    <?php endif; ?>

    <?php if (!empty($articulos)): ?>
        <div class="productos">
            <?php foreach ($articulos as $item): ?>
                <div class="producto">
                    <img src="../img/<?php echo $item['imagen'] ?? 'default.png'; ?>" alt="<?php echo $item['nombre']; ?>">
                    <h3><?php echo $item['nombre']; ?></h3>
                    <p class="precio"><?php echo $item['precio']; ?> €</p>
                    <p class="stock">Stock: <?php echo $item['stock']; ?></p>
                    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
                    <a href="admin_editar_articulo.php?id=<?php echo $item['id_articulo']; ?>" class="btn">Editar</a>                        <a href="?eliminar=<?php echo $item['id_articulo']; ?>" class="btn" onclick="return confirm('¿Eliminar este artículo?')">Eliminar</a>
                    <?php else: ?>
                    <a href="carrito.php?id=<?php echo $item['id_articulo']; ?>" class="btn">Añadir al carrito</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="mensaje-vacio">
            <p>Actualmente no hay artículos disponibles en la tienda.</p>
            <a href="index.php" class="btn">Volver al inicio</a>
        </div>
    <?php endif; ?>
</section>

</body>
</html>
