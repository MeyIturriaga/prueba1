<?php
session_start();
if(!isset($_SESSION["carrito"])){
    $_SESSION["carrito"] = [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <link rel="stylesheet" href="pgweb2t3.css">
 <title>Tienda de Comercio Electrónico</title>
</head>
<body>
 <main>
 <h1>Tienda de Comercio Electrónico</h1>

 <div class="search-container">
 <input type="text" id="busqueda-producto" placeholder="Buscar producto">
 <button onclick="buscar()">Buscar </button>
 </div>

 <div id="results-container">
  <div id="notebook">
    <h3>Notebook Lenovo</h3>
    <p>Precio: $750.000</p>

    <form action="agregar.php" method="post">
        <input
            type="hidden"
            name="producto"
            value="Notebook Lenovo">

        <button type="submit">
            Agregar al carrito
        </button>
    </form>

</div>
  <div id="telefono">
   <h3>iPhone</h3>
   <p>Precio: $500.000</p>

    <form action="agregar.php" method="post">
        <input
            type="hidden"
            name="producto"
            value="iPhone">

        <button type="submit">
            Agregar al carrito
        </button>
    </form>
  </div>
  <div id="tablet">
   <h3>Tablet Apple</h3>
   <p>Precio: $600.000</p>

    <form action="agregar.php" method="post">
        <input
            type="hidden"
            name="producto"
            value="Tablet Apple">

        <button type="submit">
            Agregar al carrito
        </button>
    </form>
  </div>
  <div id="mouse">
   <h3>Mouse</h3>
   <p>Precio: $15.000</p>
    <form action="agregar.php" method="post">
        <input
            type="hidden"
            name="producto"
            value="Mouse">

        <button type="submit">
            Agregar al carrito
        </button>
    </form>
  </div>
  <div id="audifonos">
   <h3>Audífonos</h3>
   <p>Precio: $30.000</p>
    <form action="agregar.php" method="post">
        <input
            type="hidden"
            name="producto"
            value="Audífonos">

        <button type="submit">
            Agregar al carrito
        </button>
    </form>
  </div>
  <div id="teclado">
   <h3>Teclado</h3>
   <p>Precio: $40.000</p>
    <form action="agregar.php" method="post">
        <input
            type="hidden"
            name="producto"
            value="Teclado">

        <button type="submit">
            Agregar al carrito
        </button>
    </form>
  </div>
  <div id="pesas">
   <h3>Pesas</h3>
   <p>Precio: $20.000</p>
    <form action="agregar.php" method="post">
        <input
            type="hidden"
            name="producto"
            value="Pesas">

        <button type="submit">
            Agregar al carrito
        </button>
    </form>
  </div>
  <div id="pelota">
   <h3>Pelota de fútbol</h3>
   <p>Precio: $10.000</p>
    <form action="agregar.php" method="post">
        <input
            type="hidden"
            name="producto"
            value="Pelota de fútbol">

        <button type="submit">
            Agregar al carrito
        </button>
    </form>

  </div>
  <p id="sin-coincidencias" style="display: none;">Producto no encontrado, por favor intente de nuevo.</p>
 </div>

<section id="carrito">
<h2>Carrito de compras</h2>
<ul>
<?php
foreach($_SESSION["carrito"] as $indice => $producto){
echo "<li>
        $producto
        <a href='eliminar.php?id=$indice'>
        Eliminar
        </a>
      </li>";
}
?>
</ul>
<p>
Productos agregados:
<?php
echo count($_SESSION["carrito"]);
?>
</p>
</section>

 <section id="promociones">
  <button id="activar-promocion">10% de descuento para el carrito</button>
  <p id="aviso-promocion" aria-live="polite"></p>
 </section>

<nav>
  <ul>
   <li><a href="compras.php">Registrar compras</a></li>
   <li><a href="gestion.php">Manejo productos y clientes</a></li>
   <li><a href="reseñarproducto.html">Calificar Producto</a></li>
   <li><a href="formulariopedido.html">Registrar pedido</a></li>
   <li>
    <form action="cerrarsesion.php" method="post">
     <button type="submit">Terminar sesión</button>
    </form>
   </li>
  </ul>
 </nav>

 </main>
</body>
</html>