<?php
$host = "localhost";
$usuario = "root";
$password = "";
$bd = "tienda"; // Cambia este nombre por el de tu base de datos en phpMyAdmin

$conexion = new mysqli($host, $usuario, $password, $bd);
$conexion->set_charset("utf8mb4");

if ($conexion->connect_error) {
    die("Error de conexión a la base de datos: " . $conexion->connect_error);
}