<?php

session_start();

foreach($_SESSION["carrito"] as $producto){

    echo $producto . "<br>";

}

?>
