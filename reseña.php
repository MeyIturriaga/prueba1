<?php
function registro_resena($producto, $calificacion, $comentario)
{
    return "Reseña del producto $producto: $calificacion estrellas. Comentario: $comentario";
}

$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $producto = htmlspecialchars($_POST["producto"] ?? "", ENT_QUOTES, "UTF-8");
    $calificacion = htmlspecialchars($_POST["calificacion"] ?? "", ENT_QUOTES, "UTF-8");
    $comentario = htmlspecialchars($_POST["comentario"] ?? "", ENT_QUOTES, "UTF-8");

    if ($producto !== "" && $calificacion !== "" && $comentario !== "") {
        $mensaje = registro_resena($producto, $calificacion, $comentario);
    } else {
        $mensaje = "Completa todos los campos para enviar tu reseña.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de la reseña</title>
    <link rel="stylesheet" href="pgweb2t3.css">
</head>
<body>
    <h1>Resultado</h1>
    <p><?= $mensaje ?></p>
    <a href="reseñarproducto.html">Volver al formulario</a>
    <a href= "pgweb2t3.php">Volver a la página principal</a>
</body>
</html>

