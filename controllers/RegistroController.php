<?php
require_once __DIR__ . "/../config/conexion.php";
require_once __DIR__ . "/../models/Usuario.php";

session_start();

// Solo admins pueden registrar usuarios
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "admin") {
    header("Location: /ProyectoLIS941/index.php");
    exit();
}

$usuarioModel = new Usuario($pdo);
$errores  = [];
$mensaje  = "";
$tipo     = $_POST["tipo"] ?? $_GET["tipo"] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $usuario = trim($_POST["usuario"] ?? "");
    $correo  = trim($_POST["correo"]  ?? "");
    $clave   = $_POST["clave"] ?? "";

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

    // Validaciones específicas por tipo 
    if ($tipo === "cliente") {

        $nombre    = trim($_POST["nombre"]    ?? "");
        $apellidos = trim($_POST["apellidos"] ?? "");
        $dui       = trim($_POST["dui"]       ?? "");
        $fecha_nac = trim($_POST["fecha_nacimiento"] ?? "");

        if (empty($nombre)) {
            $errores[] = "El nombre es obligatorio.";
        }

        if (empty($apellidos)) {
            $errores[] = "Los apellidos son obligatorios.";
        }

        if (!preg_match("/^[0-9]{8}-[0-9]$/", $dui)) {
            $errores[] = "El DUI no es válido. Formato esperado: 00000000-0";
        }

        if (empty($fecha_nac)) {
            $errores[] = "La fecha de nacimiento es obligatoria.";
        } else {
            $fechaObj = DateTime::createFromFormat("Y-m-d", $fecha_nac);
            if (!$fechaObj) {
                $errores[] = "La fecha de nacimiento no es válida.";
            } else {
                $edad = (new DateTime())->diff($fechaObj)->y;
                if ($edad < 18) {
                    $errores[] = "Debes ser mayor de 18 años para registrarte.";
                }
            }
        }

        if (empty($errores)) {
            $data = [
                "usuario"          => $usuario,
                "correo"           => $correo,
                "clave"            => $clave,
                "rol"              => "cliente",
                "estado"           => "activo",
                "nombre"           => $nombre,
                "apellidos"        => $apellidos,
                "dui"              => $dui,
                "fecha_nacimiento" => $fecha_nac
            ];
            $usuarioModel->registrarCliente($data);
            $mensaje = "Cliente registrado correctamente.";
        }

    } elseif ($tipo === "empresa") {

        $nombre    = trim($_POST["nombre_empresa"] ?? "");
        $nit       = trim($_POST["nit"]            ?? "");
        $direccion = trim($_POST["direccion"]      ?? "");
        $telefono  = trim($_POST["telefono"]       ?? "");

        if (empty($nombre)) {
            $errores[] = "El nombre de la empresa es obligatorio.";
        }

        if (empty($nit) || !preg_match("/^[0-9]{4}-[0-9]{6}-[0-9]{3}-[0-9]$/", $nit)) {
            $errores[] = "El NIT no es válido. Formato esperado: 0000-000000-000-0";
        }

        if (empty($direccion)) {
            $errores[] = "La dirección es obligatoria.";
        }

        if (empty($telefono) || !preg_match("/^[0-9]{4}-[0-9]{4}$/", $telefono)) {
            $errores[] = "El teléfono no es válido. Formato esperado: 0000-0000";
        }

        if (empty($errores)) {
            $data = [
                "usuario"   => $usuario,
                "correo"    => $correo,
                "clave"     => $clave,
                "rol"       => "empresa",
                "estado"    => "pendiente",
                "nombre"    => $nombre,
                "nit"       => $nit,
                "direccion" => $direccion,
                "telefono"  => $telefono
            ];
            $usuarioModel->registrarEmpresa($data);
            $mensaje = "Empresa registrada. Pendiente de aprobación por el administrador.";
        }

    } else {
        $errores[] = "Tipo de registro no válido.";
    }
}

// Cargar vista según tipo 
if ($tipo === "cliente") {
    require_once __DIR__ . "/../views/auth/registrar_cliente.php";
} elseif ($tipo === "empresa") {
    require_once __DIR__ . "/../views/auth/registrar_empresa.php";
} else {
    header("Location: /ProyectoLIS941/views/admin/dashboard.php");
    exit();
}
?>