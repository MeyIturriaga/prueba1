<?php
require_once "conexion.php";

$resultado = $_GET["resultado"] ?? "";
$mensaje = "";
if ($resultado === "ok") {
    $mensaje = "Compra guardada.";
} elseif ($resultado === "stock") {
    $mensaje = "No hay stock suficiente.";
} elseif ($resultado === "error") {
    $mensaje = "Revisa los datos de la compra.";
}

$clientes = $conexion->query("SELECT id_cliente, nombre FROM cliente ORDER BY nombre");
$productos = $conexion->query(
    "SELECT id_producto, nombre, stock FROM producto WHERE stock > 0 ORDER BY nombre"
);
$disponibilidad = $conexion->query(
    "SELECT nombre, stock,
            CASE WHEN stock > 0 THEN 'Disponible' ELSE 'Agotado' END AS estado
     FROM producto ORDER BY nombre"
);
$compras = $conexion->query("SELECT * FROM compra ORDER BY id_compra");
$comprasPorCliente = $conexion->query(
    "SELECT c.nombre, COUNT(co.id_compra) AS numero_compras
     FROM cliente c
     INNER JOIN compra co ON c.id_cliente = co.id_cliente
     GROUP BY c.id_cliente, c.nombre
     HAVING COUNT(co.id_compra) > 2
     ORDER BY numero_compras DESC"
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar compras</title>
    <link rel="stylesheet" href="pgweb2t3.css">
</head>
<body>
    <main id="gestion">
        <h1>Registrar compras</h1>
        <?php if ($mensaje !== ""): ?>
            <p class="mensaje-registro"><?= htmlspecialchars($mensaje, ENT_QUOTES, "UTF-8") ?></p>
        <?php endif; ?>

        <div class="formulariosagregar">
            <form action="procesarcompra.php" method="post">
                <h2>Nueva compra</h2>
                <label for="cliente">Cliente</label>
                <select id="cliente" name="id_cliente" required>
                <option value="">Selecciona un cliente</option>
        <?php while ($cliente = $clientes->fetch_assoc()): ?>
        <option value="<?= htmlspecialchars($cliente["id_cliente"], ENT_QUOTES, "UTF-8") ?>">
        <?= htmlspecialchars($cliente["nombre"], ENT_QUOTES, "UTF-8") ?>
        </option>
        <?php endwhile; ?>
                </select>

                <label for="producto">Producto disponible</label>
                <select id="producto" name="id_producto" required>
                    <option value="">Selecciona un producto</option>
                    <?php while ($producto = $productos->fetch_assoc()): ?>
                        <option value="<?= htmlspecialchars($producto["id_producto"], ENT_QUOTES, "UTF-8") ?>">
                            <?= htmlspecialchars($producto["nombre"], ENT_QUOTES, "UTF-8") ?>
                            (stock: <?= htmlspecialchars($producto["stock"], ENT_QUOTES, "UTF-8") ?>)
                        </option>
                    <?php endwhile; ?>
                </select>

                <label for="cantidad">Cantidad</label>
                <input id="cantidad" type="number" name="cantidad" min="1" step="1" required>
                <button type="submit">Guardar compra</button>
            </form>
        </div>

        <section class="tabla-gestion">
            <h2>Disponibilidad de productos</h2>
            <table>
                <tr><th>Producto</th><th>Stock</th><th>Estado</th></tr>
                <?php while ($producto = $disponibilidad->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($producto["nombre"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars($producto["stock"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars($producto["estado"], ENT_QUOTES, "UTF-8") ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </section>

        <section class="tabla-gestion">
            <h2>Compras registradas</h2>
            <table>
                <tr><th>ID</th><th>Cantidad</th><th>Total</th><th>Fecha</th><th>ID producto</th><th>ID cliente</th></tr>
                <?php while ($compra = $compras->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($compra["id_compra"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars($compra["cantidad"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars($compra["total"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars($compra["fecha"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars($compra["id_producto"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars($compra["id_cliente"], ENT_QUOTES, "UTF-8") ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </section>

<section class="tabla-gestion">
    <h2>Clientes con varias compras</h2>
    <table>
        <tr><th>Cliente</th><th>Número de compras</th></tr>
        <?php if ($comprasPorCliente->num_rows > 0): ?>
            <?php while ($cliente = $comprasPorCliente->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($cliente["nombre"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($cliente["numero_compras"], ENT_QUOTES, "UTF-8") ?></td>
                </tr>
            <?php endwhile; ?>
        <?php endif; ?>
    </table>
</section>

        <p><a href="pgweb2t3.php">Volver a la tienda</a></p>
    </main>
</body>
</html>
