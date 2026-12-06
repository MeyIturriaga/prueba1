<?php
require_once "conexion.php";

$mensaje = "";

$resultado = $_GET["resultado"] ?? "";
if ($resultado === "producto") {
    $mensaje = "Producto guardado correctamente.";
} elseif ($resultado === "cliente") {
    $mensaje = "Cliente guardado correctamente.";
} elseif ($resultado === "error") {
    $mensaje = "Revisa los datos ingresados.";
}

$productosBD = $conexion->query("SELECT * FROM producto ORDER BY id_producto");
$clientesBD = $conexion->query("SELECT * FROM cliente ORDER BY id_cliente");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manejo de los productos y clientes</title>
    <link rel="stylesheet" href="pgweb2t3.css">


    <script>
        function validarprod(formulario) {
            const precio = Number(formulario.elements["precio"].value);
            const stock = Number(formulario.elements["stock"].value);

            if (formulario.elements["nombre"].value.trim() === "" ||
                !Number.isFinite(precio) || precio < 0 ||
                !Number.isInteger(stock) || stock < 0) {
                alert("Ingresa datos válidos para el producto.");
                return false;
            }
            return true;
        }

        function validarclient(formulario) {
            if (formulario.elements["nombre"].value.trim() === "" ||
                formulario.elements["direccion"].value.trim() === "" ||
                !formulario.elements["email"].checkValidity()) {
                alert("Ingresa datos válidos para el cliente.");
                return false;
            }
            return true;
        }
    </script>

    
</head>
<body>
    <main id="gestion">
        <h1>Manejo de productos y clientes</h1>

        <?php if ($mensaje !== ""): ?>
            <p class="mensaje-registro"><?= htmlspecialchars($mensaje, ENT_QUOTES, "UTF-8") ?></p>
        <?php endif; ?>

        <div class="formulariosagregar">
            <form action="procesodatos.php" method="post" onsubmit="return validarprod(this)">
                <h2>Agregar producto</h2>
                <input type="hidden" name="tipo" value="producto">
                <label for="producto-nombre">Nombre</label>
                <input id="producto-nombre" type="text" name="nombre" maxlength="100" required>
                <label for="producto-descripcion">Descripción</label>
                <textarea id="producto-descripcion" name="descripcion"></textarea>
                <label for="producto-precio">Precio</label>
                <input id="producto-precio" type="number" name="precio" min="0" step="0.01" required>
                <label for="producto-stock">Stock</label>
                <input id="producto-stock" type="number" name="stock" min="0" step="1" required>
                <button type="submit">Guardar nuevo producto</button>
            </form>

            <form action="procesodatos.php" method="post" onsubmit="return validarclient(this)">
                <h2>Agregar cliente</h2>
                <input type="hidden" name="tipo" value="cliente">
                <label for="cliente-nombre">Nombre</label>
                <input id="cliente-nombre" type="text" name="nombre" maxlength="100" required>
                <label for="cliente-email">Correo</label>
                <input id="cliente-email" type="email" name="email" maxlength="100" required>
                <label for="cliente-direccion">Dirección</label>
                <input id="cliente-direccion" type="text" name="direccion" maxlength="255" required>
                <button type="submit">Guardar nuevo cliente</button>
            </form>
        </div>

        <section class="tabla-gestion">
            <h2>Productos registrados</h2>
            <table>
                <tr><th>Nombre</th><th>Descripción</th><th>Precio</th><th>Stock</th></tr>
                <?php while ($producto = $productosBD->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($producto["nombre"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars($producto["descripcion"] ?? "", ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars($producto["precio"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars($producto["stock"], ENT_QUOTES, "UTF-8") ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </section>

        <section class="tabla-gestion">
            <h2>Clientes registrados</h2>
            <table>
                <tr><th>Nombre</th><th>Correo electrónico</th><th>Dirección</th></tr>
                <?php while ($cliente = $clientesBD->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($cliente["nombre"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars($cliente["email"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars($cliente["direccion"], ENT_QUOTES, "UTF-8") ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </section>

        <p><a href="pgweb2t3.php">Volver a la tienda</a></p>
    </main>
</body>
</html>
