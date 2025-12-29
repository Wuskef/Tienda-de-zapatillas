<?php
session_start();
require_once "../datos/conexion.php";

// Inicializa carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Añadir artículo si viene id por GET
if (isset($_GET['id'])) {
    $id_articulo = $_GET['id'];
    if (isset($_SESSION['carrito'][$id_articulo])) {
        $_SESSION['carrito'][$id_articulo] += 1;
    } else {
        $_SESSION['carrito'][$id_articulo] = 1;
    }
    header("Location: carrito.php"); // Redirige y evita duplicar la acción al refrescar
    exit;
}

// Eliminar artículo
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    unset($_SESSION['carrito'][$id]);
    header("Location: carrito.php");
    exit;
}

// Actualizar cantidades
if (isset($_POST['actualizar'])) {
    foreach ($_POST['cantidades'] as $id => $cantidad) {
        if ($cantidad <= 0) {
            unset($_SESSION['carrito'][$id]); // Si la cantidad es 0 o menor se elimina el artículo, si no se actualiza la cantidad
        } else {
            $_SESSION['carrito'][$id] = $cantidad;
        }
    }
}


$carrito = $_SESSION['carrito'] ?? []; // Guardamos el carrito en una variable
$articulos = []; // Inicializar para evitar errores

if (!empty($carrito)) {
    $ids = array_keys($carrito); // Consultamos la base de datos si el carrito no está vacío y btenemos los ids de los artículos
    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    $sql = "SELECT * FROM articulos WHERE id_articulo IN ($placeholders)";
    $stmt = $conexion->prepare($sql);
    $stmt->execute($ids);
    $articulos = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito de compras</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="pag-formulario"> <header>
    <h1><a href="index.php" style="text-decoration: none; color: inherit;">Nova Runners</a></h1>
    </header>

    <section class="ofertas">
        <h2>Tu carrito</h2>

        <?php if (empty($carrito)): ?>
            <div class="mensaje-vacio">
                <p>Tu carrito está actualmente vacío.</p>
                <a href="ver_articulos.php" class="btn">Volver</a>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Artículo</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total = 0;
                    foreach ($articulos as $articulo):
                        $cantidad = $carrito[$articulo['id_articulo']];
                        $subtotal = $cantidad * $articulo['precio'];
                        $total += $subtotal;
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($articulo['nombre']) ?></td>
                        <td><?= number_format($articulo['precio'], 2) ?> €</td>
                        <td>
                            <input type="number" name="cantidades[<?= $articulo['id_articulo'] ?>]" value="<?= $cantidad ?>" min="0">
                        </td>
                        <td>
                            <a href="carrito.php?eliminar=<?= $articulo['id_articulo'] ?>">Eliminar</a>
                        </td>
                        <td><?= number_format($subtotal, 2) ?> €</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align:right;"><strong>Total</strong></td>
                        <td><strong><?= number_format($total, 2) ?> €</strong></td>
                    </tr>
                </tfoot>
            </table>

            <form method="post" action="confirmar_compra.php" style="background:transparent; box-shadow:none; margin: 20px auto;">
                <button type="submit" name="confirmar" class="btn">Confirmar compra</button>
            </form>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="ver_articulos.php" style="color: #a855f7; text-decoration: none;">⬅ Volver</a>
            </div>
        <?php endif; ?>
    </section>
</body>
</html>