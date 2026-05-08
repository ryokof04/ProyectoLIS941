<?php
require_once __DIR__ . "/../config/conexion.php";
require_once __DIR__ . "/../models/Recuperacion.php";

session_start();

$recuperacionModel = new Recuperacion($pdo);
$errores = [];
$mensaje = "";
$token_url = trim($_GET["token"] ?? "");
$paso      = trim($_GET["paso"]  ?? "1");

// ── PASO 1 → Recibir correo y generar token ────────────────────────
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["correo"])) {

    $correo = trim($_POST["correo"]);
    $rol    = trim($_POST["rol"]);

    if (empty($correo) || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "Ingresá un correo electrónico válido.";
    } elseif (empty($rol)) {
        $errores[] = "Seleccioná el tipo de cuenta.";
    } else {
        $usuario = $recuperacionModel->buscarPorCorreoYRol($correo, $rol);

        if ($usuario) {
            $token = bin2hex(random_bytes(32));
            $recuperacionModel->guardarToken($usuario["id"], $token);

            // ── En producción: enviar correo con mail() ──────────────
            // $enlace = "http://tudominio.com/ProyectoLIS941/controllers/RecuperacionController.php"
            //         . "?paso=3&token=" . $token;
            // $asunto  = "Recuperar contraseña — La Cuponera SV";
            // $cuerpo  = "Haz clic en el siguiente enlace para restablecer tu contraseña:\n" . $enlace;
            // mail($correo, $asunto, $cuerpo);
            // ────────────────────────────────────────────────────────

            // ── Solo para desarrollo: mostrar token directo ──────────
            // Eliminar estas dos líneas en producción
            // y dejar solo el correo de arriba
            $_SESSION["token_dev"] = $token;
            // ────────────────────────────────────────────────────────
        }

        // Siempre redirigir al paso 2 sin revelar
        // si el correo existe o no (seguridad)
        header("Location: /ProyectoLIS941/controllers/RecuperacionController.php?paso=2");
        exit();
    }
}

// ── PASO 3 → Validar token y guardar nueva contraseña ─────────────
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["nueva_clave"])) {

    $token        = trim($_POST["token"]);
    $nuevaClave   = $_POST["nueva_clave"];
    $confirmar    = $_POST["confirmar_clave"];

    if (strlen($nuevaClave) < 6) {
        $errores[] = "La contraseña debe tener al menos 6 caracteres.";
    } elseif ($nuevaClave !== $confirmar) {
        $errores[] = "Las contraseñas no coinciden.";
    } else {
        $usuario = $recuperacionModel->validarToken($token);

        if ($usuario) {
            $recuperacionModel->actualizarClave($usuario["id"], $nuevaClave);
            $paso = "exito";
        } else {
            $errores[] = "El enlace ha expirado o no es válido. Solicitá uno nuevo.";
            $paso = "1";
        }
    }
}

// ── Validar token si viene desde el enlace del correo ─────────────
if ($paso === "3" && !empty($token_url)) {
    $usuarioToken = $recuperacionModel->validarToken($token_url);
    if (!$usuarioToken) {
        $errores[] = "El enlace ha expirado o no es válido. Solicitá uno nuevo.";
        $paso = "1";
    }
}

// ── Cargar vista ───────────────────────────────────────────────────
require_once __DIR__ . "/../views/auth/recuperar_contrasena.php";
?>