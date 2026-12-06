<?php
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: compras.php");
    exit;
}

$idCliente = filter_var($_POST["id_cliente"] ?? "", FILTER_VALIDATE_INT);
$idProducto = filter_var($_POST["id_producto"] ?? "", FILTER_VALIDATE_INT);
$cantidad = filter_var($_POST["cantidad"] ?? "", FILTER_VALIDATE_INT);

if ($idCliente === false || $idCliente < 1 ||
    $idProducto === false || $idProducto < 1 ||
    $cantidad === false || $cantidad < 1) {
    header("Location: compras.php?resultado=error");
    exit;
}

$conexion->begin_transaction();
$consulta = $conexion->prepare(
    "SELECT precio, stock FROM producto WHERE id_producto = ?"
);
$consulta->bind_param("i", $idProducto);
$consulta->execute();
$consulta->bind_result($precio, $stock);

if (!$consulta->fetch() || $stock < $cantidad) {
    $conexion->rollback();
    header("Location: compras.php?resultado=stock");
    exit;}
$consulta->close();

$total = $precio * $cantidad;
$insertar = $conexion->prepare(
    "INSERT INTO compra (cantidad, total, fecha, id_producto, id_cliente)
     VALUES (?, ?, CURDATE(), ?, ?)"
);
$insertar->bind_param("idii", $cantidad, $total, $idProducto, $idCliente);

if (!$insertar->execute()) {
    $conexion->rollback();
    header("Location: compras.php?resultado=error");
    exit;
}

$actualizar = $conexion->prepare(
    "UPDATE producto SET stock = stock - ? WHERE id_producto = ?");
$actualizar->bind_param("ii", $cantidad, $idProducto);

if ($actualizar->execute()) {
    $conexion->commit();
    header("Location: compras.php?resultado=ok");} 
    else {
    $conexion->rollback();
    header("Location: compras.php?resultado=error");
}
exit;
