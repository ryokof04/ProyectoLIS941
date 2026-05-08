<?php
require_once __DIR__ . "/../config/conexion.php";
require_once __DIR__ . "/../models/Empresa.php";

session_start();

// Solo administradores pueden acceder
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "admin") {
    header("Location: /ProyectoLIS941/views/auth/login.php");
    exit();
}

$empresaModel = new Empresa($pdo);
$errores  = [];
$mensaje  = "";

// Procesar formulario (aprobar o rechazar) 
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id     = (int)($_POST["id"] ?? 0);
    $accion = trim($_POST["accion"] ?? "");

    if (!$id) {
        $errores[] = "ID de empresa inválido.";

    } elseif ($accion === "aprobar") {
        $comision = trim($_POST["comision"] ?? "");

        if ($comision === "" || !is_numeric($comision)) {
            $errores[] = "El porcentaje de comisión es obligatorio y debe ser numérico.";
        } elseif ($comision < 1 || $comision > 100) {
            $errores[] = "El porcentaje debe estar entre 1 y 100.";
        } else {
            if ($empresaModel->aprobar($id, $comision)) {
                $mensaje = "Empresa aprobada correctamente con {$comision}% de comisión.";
            } else {
                $errores[] = "No se pudo aprobar la empresa. Intentá de nuevo.";
            }
        }

    } elseif ($accion === "rechazar") {
        if ($empresaModel->rechazar($id)) {
            $mensaje = "Empresa rechazada correctamente.";
        } else {
            $errores[] = "No se pudo rechazar la empresa. Intentá de nuevo.";
        }

    } else {
        $errores[] = "Acción no válida.";
    }
}

// Obtener listas por estado 
$pendientes = $empresaModel->getEmpresas("pendiente");
$aprobadas  = $empresaModel->getEmpresas("aprobada");
$rechazadas = $empresaModel->getEmpresas("rechazada");

// Cargar vista 
require_once __DIR__ . "/../views/admin/aprobacion_empresas.php";
?>