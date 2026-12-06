<?php
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: gestion.php");
    exit;
}

$tipo = $_POST["tipo"] ?? "";
$nombre = trim($_POST["nombre"] ?? "");
$resultado = "error";

if ($tipo === "producto") {
    $descripcion = trim($_POST["descripcion"] ?? "");
    $precio = $_POST["precio"] ?? "";
    $stock = filter_var($_POST["stock"] ?? "", FILTER_VALIDATE_INT);

    if ($nombre !== "" && is_numeric($precio) && $precio >= 0 && $stock !== false && $stock >= 0) {
        $consulta = $conexion->prepare(
            "INSERT INTO producto (nombre, descripcion, precio, stock) VALUES (?, ?, ?, ?)"
        );
        $precio = (float) $precio;
        $consulta->bind_param("ssdi", $nombre, $descripcion, $precio, $stock);

        if ($consulta->execute()) {
            $resultado = "producto";
        }
    }
} elseif ($tipo === "cliente") {
    $email = trim($_POST["email"] ?? "");
    $direccion = trim($_POST["direccion"] ?? "");

    if ($nombre !== "" && filter_var($email, FILTER_VALIDATE_EMAIL) && $direccion !== "") {
        $consulta = $conexion->prepare(
            "INSERT INTO cliente (nombre, email, direccion) VALUES (?, ?, ?)"
        );
        $consulta->bind_param("sss", $nombre, $email, $direccion);

        if ($consulta->execute()) {
            $resultado = "cliente";
        }
    }
}

header("Location: gestion.php?resultado=" . $resultado);
exit;
