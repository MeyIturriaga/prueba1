<?php

$host = "localhost";
$usuario = "root";
$password = "";
$baseDatos = "tienda";

$conn = new mysqli($host, $usuario, $password, $baseDatos);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

echo "Conexión exitosa a la base de datos.";

?>