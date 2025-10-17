<?php
$conexion = new mysqli("localhost", "root", "", "tienda_mascotas");

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}
?>
