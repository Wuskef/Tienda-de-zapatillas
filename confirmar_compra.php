<?php
session_start();
require_once "../datos/conexion.php"; // Conexión a la base de datos

if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    echo "<p>No tienes artículos en el carrito. <a href='ver_articulos.php'>Volver a la tienda</a></p>"; // Comprobar si hay carrito
    exit;
}

$id_usuario = $_SESSION['id_usuario'] ?? 1; // Cambiar si tienes login real

$carrito = $_SESSION['carrito'];
$total = 0;

foreach ($carrito as $id_articulo => $cantidad) {
    $stmt = $conexion->prepare("SELECT precio, stock FROM articulos WHERE id_articulo = ?"); //Calcular total y preparar detalles
    $stmt->execute([$id_articulo]);
    $art = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$art) continue;

    $subtotal = $art['precio'] * $cantidad;
    $total += $subtotal;

    if ($art['stock'] < $cantidad) {
        echo "<p>No hay suficiente stock para el artículo ID $id_articulo.</p>"; //Comprobar stock suficiente
        echo "<a href='carrito.php'>Volver al carrito</a>";
        exit;
    }
}

$stmt = $conexion->prepare("INSERT INTO pedidos (id_usuario, total, fecha) VALUES (?, ?, NOW())"); //Insertar pedido en la tabla pedidos
$stmt->execute([$id_usuario, $total]);
$id_pedido = $conexion->lastInsertId();

//nsertar detalle de pedido y actualizar stock
foreach ($carrito as $id_articulo => $cantidad) {
    $stmt = $conexion->prepare("INSERT INTO detalle_pedidos (id_pedido, id_articulo, cantidad) VALUES (?, ?, ?)");// Detalle de pedido
    $stmt->execute([$id_pedido, $id_articulo, $cantidad]);

    $stmt = $conexion->prepare("UPDATE articulos SET stock = stock - ? WHERE id_articulo = ?");  // Actualizar stock
    $stmt->execute([$cantidad, $id_articulo]);
}

unset($_SESSION['carrito']); //Limpiar carrito
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Compra confirmada</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="pag-formulario">
    <header>
        <h1>✅ ¡Compra realizada con éxito!</h1>
    </header>
    <section class="ofertas">
        <p>Gracias por tu compra. Total: <strong><?= number_format($total,2) ?> €</strong></p>
        <a href="index.php" class="btn">⬅ Volver a la tienda</a>
    </section>
</body>
</html>
