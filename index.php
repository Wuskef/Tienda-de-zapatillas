<?php
session_start(); // Iniciamos la sesión para poder acceder a los datos del usuario y del carrito

$carrito_count = 0;
if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) {
    $carrito_count = array_sum($_SESSION['carrito']);  // Para contar artículos en el carrito
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda de Zapatillas</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header>
    <h1><a href="index.php" class="logo">Nova Runners</a></h1>
    
    <nav class="nav-header">
        <?php if(isset($_SESSION['usuario'])): ?>  <!-- Si el usuario ha iniciado sesión -->
            <span class="saludo">Hola, <?= $_SESSION['usuario'] ?> 👋</span>
            <a href="cerrar_sesion.php" class="btn-sesion">Cerrar sesión</a>
        <?php else: ?>
            <a href="login.php" class="btn-sesion">Iniciar sesión</a>
            <a href="registro.php" class="btn-sesion">Registrarse</a>
        <?php endif; ?>

        <!-- Botón Ver carrito -->
        <a href="carrito.php" class="btn-carrito">
            🛒 Ver carrito
            <?php if ($carrito_count > 0): ?>
                <span class="notificacion-carrito"><?= $carrito_count ?></span>
            <?php endif; ?>
        </a>
    </nav>
</header>
<main>
    <section class="hero"> 
        <h2>Bienvenido a nuestra tienda de zapatillas</h2>
        <p>Descubre nuestra colección y encuentra tus zapatillas.</p>
        <a href="ver_articulos.php" class="btn">Ver artículos</a>
    </section>

    <section class="ofertas">
    <h3>Ofertas destacadas</h3>
    
    <div class="productos"> 

        <div class="producto">
            <img src="../img/oferta1.jpg" alt="Zapatilla Running">
            <h3>Nova Speed Pro</h3>
            <p class="precio">59,99 €</p>
            <a href="#" class="btn">Ver oferta</a>
        </div>

        <div class="producto">
            <img src="../img/oferta2.jpg" alt="Zapatilla Urban">
            <h3>Urban Street Púrpura</h3>
            <p class="precio">65,00 €</p>
            <a href="#" class="btn">Ver oferta</a>
        </div>

        <div class="producto">
            <img src="../img/oferta3.jpg" alt="Zapatilla Classic">
            <h3>Classic White Edition</h3>
            <p class="precio">45,00 €</p>
            <a href="#" class="btn">Ver oferta</a>
        </div>

    </div> </section>
</main>

<footer>
    <div class="footer-container">
        <div class="footer-section">
            <h4>Contacto</h4>
            <p>📞 +34 600 000 000</p>
            <p>✉️ contacto@novarunners.com</p>
            <p>📍 Calle Principal, 123 - España</p>
        </div>
        <div class="footer-section">
            <p>&copy; 2025 Todos los derechos reservados.</p>
        </div>
    </div>
</footer>
<script src="../js/main.js"></script>
</body>
</html>

