<?php
session_start();
session_regenerate_id(true);
$_SESSION['usuario_id'] = $usuario['id'];