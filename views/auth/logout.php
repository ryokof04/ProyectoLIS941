<?php
session_start();
session_unset();
session_destroy();

header("Location: /ProyectoLIS941/index.php");
exit();
?>