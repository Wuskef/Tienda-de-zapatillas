<?php
require_once "../datos/conexion.php";
session_start();

// Solo permite admins
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    die("Acceso denegado. Solo administradores.");
}

// Obtener el ID del usuario a eliminar
if (!isset($_GET['id'])) {
    die("ID de usuario no especificado");
}
$id_usuario = $_GET['id'];

// Para evitar que el admin se borre a sí mismo
if ($_SESSION['usuario'] == $id_usuario) {
    die("No puedes eliminar tu propia cuenta mientras estás logueado");
}

// Eliminar usuario
$sql = "DELETE FROM usuarios WHERE id_usuario = :id";
$stmt = $conexion->prepare($sql);
$stmt->bindParam(':id', $id_usuario);
$stmt->execute();

// Redirigir al panel después de eliminar
header("Location: admin_usuario.php");
exit;
