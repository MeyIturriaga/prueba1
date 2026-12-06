<?php
session_start();
if(isset($_GET["id"])){
    unset(
        $_SESSION["carrito"][$_GET["id"]]
    );
}
header("Location: pgweb2t3.php");
exit();
?>  