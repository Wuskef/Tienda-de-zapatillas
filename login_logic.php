<?php
require_once "../datos/conexion.php"; //Conexión a base de datos
session_start(); // Iniciamos la sesión para guardar los datos del usuario logueado

// Comprobamos si el formulario de login ha sido enviado
if (isset($_POST['entrar'])) {
    $email = $_POST['email']; // Recogemos los datos enviados por el formulario
    $password = $_POST['password'];

    $sql = "SELECT * FROM usuarios WHERE email=:email"; // Preparamos la consulta para buscar el usuario por el email
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    // Guardamos en sesión el nombre y el rol del usuario
    if ($usuario && password_verify($password, $usuario['password'])) {
        $_SESSION['usuario'] = $usuario['nombre']; // Comprobamos si el usuario existe y si la contraseña coincide
        $_SESSION['rol'] = $usuario['rol'];

        // Redirigir según el rol
        if ($_SESSION['rol'] == 'admin') {
            header("Location: ../cliente/admin_usuario.php"); // Si es administrador, vamos a la página de administración
          exit;
        } else {
            header("Location: ../cliente/pagina_cliente.php"); // Si es cliente, vamos a la página de cliente
        }
    } else {
        echo "<p style='color:red;'>Usuario o contraseña incorrectos</p>"; // Mensaje de error si usuario o contraseña son incorrectos
    }
}
?>
