<?php

require_once("pedido.php");

if ($_SERVER["REQUEST_METHOD"] === "POST")
{
    $descripcionpedido = $_POST["descripcionPedido"] ?? "";
    $tipopedido = $_POST["tipoPedido"] ?? "";
    $producto = $_POST["producto"] ?? "";
    $unidades = $_POST["unidades"] ?? "";
    $observaciones = $_POST["observaciones"] ?? "";

    $pedido = new Pedido(
        $descripcionpedido,
        $tipopedido,
        $producto,
        $unidades,
        $observaciones
    );

} else {
    $pedido = null;
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido registrado</title>
    <link rel="stylesheet" href="pgweb2t3.css">
</head>
<body>
    <main>
        <section id="pedidos">
            <?php if ($pedido !== null): ?>
                <h2>Pedido registrado</h2>
                <p>Descripción: <?= htmlspecialchars($pedido->descpedido, ENT_QUOTES, "UTF-8") ?></p>
                <p>Tipo: <?= htmlspecialchars($pedido->tipopedido, ENT_QUOTES, "UTF-8") ?></p>
                <p>Producto: <?= htmlspecialchars($pedido->producto, ENT_QUOTES, "UTF-8") ?></p>
                <p>Unidades: <?= htmlspecialchars((string) $pedido->unidades, ENT_QUOTES, "UTF-8") ?></p>
                <p>Observaciones: <?= htmlspecialchars($pedido->observaciones, ENT_QUOTES, "UTF-8") ?></p>
                <a href="formulariopedido.html">Registrar otro pedido</a>
                <a href="pgweb2t3.php">Volver a la página principal</a>
            <?php else: ?>
                <h2>Registrar pedido</h2>
                <p>Accede desde el <a href="formulariopedido.html">formulario de pedido</a>.</p>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>