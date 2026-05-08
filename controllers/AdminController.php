<?php
require_once __DIR__ . "/../config/conexion.php";
require_once __DIR__ . "/../models/Usuario.php";

session_start();

// Solo admins pueden crear otros admins
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "admin") {
    header("Location: /ProyectoLIS941/index.php");
    exit();
}

$usuarioModel = new Usuario($pdo);
$errores  = [];
$mensaje  = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $usuario = trim($_POST["usuario"] ?? "");
    $correo  = trim($_POST["correo"]  ?? "");
    $clave   = $_POST["clave"] ?? "";

    // Validaciones
    if (empty($usuario)) {
        $errores[] = "El nombre de usuario es obligatorio.";
    } elseif (strlen($usuario) < 4) {
        $errores[] = "El usuario debe tener al menos 4 caracteres.";
    }

    if (empty($correo)) {
        $errores[] = "El correo electrónico es obligatorio.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo electrónico no es válido.";
    }

    if (empty($clave)) {
        $errores[] = "La contraseña es obligatoria.";
    } elseif (strlen($clave) < 6) {
        $errores[] = "La contraseña debe tener al menos 6 caracteres.";
    }

    if ($usuarioModel->existeUsuario($usuario)) {
        $errores[] = "El nombre de usuario ya está en uso.";
    }

    if ($usuarioModel->existeCorreo($correo)) {
        $errores[] = "El correo electrónico ya está registrado.";
    }

    // Si no hay errores, registrar admin
    if (empty($errores)) {
        $data = [
            "usuario" => $usuario,
            "correo"  => $correo,
            "clave"   => $clave,
            "rol"     => "admin",
            "estado"  => "activo"
        ];

        if ($usuarioModel->registrar($data)) {
            $mensaje = "Administrador creado correctamente.";
        } else {
            $errores[] = "Ocurrió un error al crear el administrador. Intentá de nuevo.";
        }
    }
}

// Cargar vista 
require_once __DIR__ . "/../views/admin/crear_admin.php";
?>