<?php
$host = "localhost";
$usuario_db = "root";
$password_db = "";
$base_datos = "acopio";


$conexion = new mysqli($host, $usuario_db, $password_db, $base_datos);


if ($conexion->connect_error) {
    die("Error de conexión a la base de datos: " . $conexion->connect_error);
}

$conexion->set_charset("utf8");
?>