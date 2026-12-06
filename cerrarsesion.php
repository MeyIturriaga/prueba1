<?php
session_start();
session_unset();
session_destroy();

header("Location: pgweb2t3.php");
exit;
