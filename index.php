<?php
session_start();

if (!isset($_SESSION["rol"])) {
    include "views/auth/login.php";
} else {
    switch ($_SESSION["rol"]) {
        case "admin":
            header("Location: views/admin/dashboard.php");
            break;
        case "empresa":
            header("Location: views/empresa/dashboard.php");
            break;
        case "cliente":
            header("Location: views/cliente/dashboard.php");
            break;
    }
}
?>