<?php
session_start();
if(isset($_POST["producto"])){
    $_SESSION["carrito"][] =
    $_POST["producto"];
}
header("Location: pgweb2t3.php");
exit();
?>