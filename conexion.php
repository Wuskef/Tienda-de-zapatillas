<?php
$host = "localhost";
$db = "tienda_zapatillas"; //Nombre de la base de datos
$user = "root";  //Usuario por defecto de XAMPP
$pass = "";      //Contraseña por defecto (vacía en XAMPP)

// Intentamos establecer la conexión con la base de datos usando PDO
try {
    $conexion = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass); //Nuevo objeto PDO con los datos de conexión

    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Configurar PDO para que muestre errores como excepciones
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage(); // Si ocurre un error en la conexión, entramos en el catch y mostramos el mensaje
    exit; // Detiene la ejecución del script por seguridad
}
?>
