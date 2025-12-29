<?php
session_start(); //Inicio de sesión para acceder a los datos del usuario
require_once "../datos/conexion.php"; //Conexión a base de datos

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    die("Acceso denegado");
}

$id = $_GET['id']; //Recoge id del artículo que se va a eliminar desde la URL

$stmt = $conexion->prepare("DELETE FROM articulos WHERE id_articulo=:id"); //Prepara consulta SQL para eliminar el artículo
$stmt->bindParam(':id', $id); //Asocia id al parámetro de la consulta
$stmt->execute(); //Elimina el artículo

header("Location: admin_articulos.php"); //Redirige a la página de gestión de artículos
exit;
