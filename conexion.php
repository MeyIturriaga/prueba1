<?php
$conexion = new mysqli(
"localhost",
"root",
"",
"tienda");


if ($conexion->connect_error) {
    die("Error: " . $conexion->connect_error);
}
?>