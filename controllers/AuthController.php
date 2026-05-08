<?php
require_once __DIR__ . "/../config/conexion.php";
require_once __DIR__ . "/../models/Usuario.php";

session_start();

$usuarioModel = new Usuario($pdo);
$errores = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $usuario = trim($_POST["usuario"] ?? "");
    $clave   = $_POST["clave"] ?? "";

    // Validaciones
    if (empty($usuario)) {
        $errores[] = "El usuario es obligatorio.";
    }

    if (empty($clave)) {
        $errores[] = "La contraseña es obligatoria.";
    }

    // Si no hay errores, intentar login
    if (empty($errores)) {
        $user = $usuarioModel->login($usuario, $clave);

        if ($user) {
            // Guardar datos de sesión
            $_SESSION["id"]      = $user["id"];
            $_SESSION["usuario"] = $user["usuario"];
            $_SESSION["rol"]     = $user["rol"];

            // Redirigir según rol
            switch ($user["rol"]) {
                case "admin":
                    header("Location: /ProyectoLIS941/views/admin/dashboard.php");
                    break;
                case "empresa":
                    header("Location: /ProyectoLIS941/views/empresa/dashboard.php");
                    break;
                case "cliente":
                    header("Location: /ProyectoLIS941/views/cliente/dashboard.php");
                    break;
                default:
                    header("Location: /ProyectoLIS941/index.php");
                    break;
            }
            exit();

        } else {
            $errores[] = "Usuario o contraseña incorrectos.";
        }
    }
}

// Si hay errores, volver al login con mensajes
require_once __DIR__ . "/../views/auth/login.php";
?>