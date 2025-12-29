<?php
require_once "../datos/conexion.php"; //Conexión base de datos

if (isset($_POST['registrar'])) {
    $nombre = $_POST['nombre']; // Recogemos los datos enviados por el usuario
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hashea la contraseña para guardarla de forma segura

    try {
        $sql = "INSERT INTO usuarios (nombre, email, password) VALUES (:nombre, :email, :password)"; // Preparamos la consulta SQL para insertar un nuevo usuario
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password);

        // Ejecutamos la consulta
        if ($stmt->execute()) {
            ?>
            <!DOCTYPE html>
            <html lang="es">
            <head>
                <meta charset="UTF-8">
                <link rel="stylesheet" href="../css/style.css">
                <title>Registro completado</title>
            </head>
            <body class="pag-formulario">
                <div class="confirmacion-container">
                    <div class="mensaje-vacio">
                        <div class="check-icon">✓</div>
                        <h2>¡Usuario creado correctamente!</h2>
                        <p>Tu cuenta ha sido registrada con éxito. Ya puedes empezar a comprar tus zapatillas favoritas.</p>
                        
                        <div class="botones-confirmacion">
                        <a href="/tienda_zapatillas/cliente/index.php" class="btn btn-secundario">Ir al Inicio</a>
                        <a href="/tienda_zapatillas/cliente/login.php" class="btn">Iniciar Sesión</a>
                    </div>
                    </div>
                </div>
            </body>
            </html>
            <?php
            exit(); 
        }

    } catch (PDOException $e) {
        // Manejo de error por email repetido
        if ($e->getCode() == 23000) {
            echo "<script>alert('Error: Este correo ya está registrado.'); window.history.back();</script>"; //MEnsaje de error
        } else {
            echo "Error inesperado: " . $e->getMessage();
        }
    }
}
?>