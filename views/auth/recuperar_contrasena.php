<?php
// Protección: solo se accede desde RecuperacionController.php
if (!isset($paso)) {
    die("Acceso directo no permitido.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Recuperar Contraseña — La Cuponera SV</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-dark d-flex justify-content-center align-items-center vh-100">

<div class="card shadow p-4" style="width:420px">

  <!-- Logo -->
  <div class="text-center mb-4">
    <i class="bi bi-ticket-perforated-fill text-warning fs-1"></i>
    <h4 class="fw-bold mt-2">La Cuponera SV</h4>
    <p class="text-muted small mb-0">Recuperación de contraseña</p>
  </div>

  <!-- Errores -->
  <?php if (!empty($errores)): ?>
    <div class="alert alert-danger py-2 small">
      <?php foreach ($errores as $e): ?>
        <div>
          <i class="bi bi-exclamation-triangle-fill me-1"></i>
          <?php echo htmlspecialchars($e); ?>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <?php if ($paso === "1"): ?>
  <!-- PASO 1: Ingresar correo -->

  <div class="alert alert-info d-flex gap-2 py-2 small mb-3" role="alert">
    <i class="bi bi-info-circle-fill mt-1 flex-shrink-0"></i>
    <span>
      Ingresá tu correo registrado y seleccioná el tipo de cuenta.
      Te enviaremos un enlace válido por <strong>30 minutos</strong>.
    </span>
  </div>

  <form method="POST"
    action="/ProyectoLIS941/controllers/RecuperacionController.php"
    novalidate>

    <div class="mb-3">
      <label class="form-label fw-semibold">Correo electrónico</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
        <input type="email" name="correo" class="form-control"
          placeholder="ejemplo@correo.com"
          value="<?php echo htmlspecialchars($_POST['correo'] ?? ''); ?>"
          required>
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label fw-semibold">Tipo de cuenta</label>
      <select name="rol" class="form-select" required>
        <option value="">— Seleccioná tu tipo de cuenta —</option>
        <option value="cliente"
          <?php echo (($_POST["rol"] ?? "") === "cliente" ? "selected" : ""); ?>>
          Cliente
        </option>
        <option value="empresa"
          <?php echo (($_POST["rol"] ?? "") === "empresa" ? "selected" : ""); ?>>
          Empresa
        </option>
        <option value="admin"
          <?php echo (($_POST["rol"] ?? "") === "admin" ? "selected" : ""); ?>>
          Administrador
        </option>
      </select>
      <div class="form-text">
        Seleccioná el tipo de cuenta asociado a ese correo.
      </div>
    </div>

    <button type="submit" class="btn btn-warning w-100 fw-semibold">
      <i class="bi bi-send-fill me-1"></i>Enviar enlace de recuperación
    </button>
  </form>

  <?php elseif ($paso === "2"): ?>
  <!-- PASO 2: Correo enviado -->

  <div class="text-center py-2">
    <i class="bi bi-envelope-check-fill text-success" style="font-size:3.5rem"></i>
    <h5 class="fw-bold mt-3">¡Listo!</h5>
    <p class="text-muted small mt-2">
      Si el correo ingresado está registrado en el sistema, recibirás
      un enlace para restablecer tu contraseña. Revisá tu bandeja de
      entrada o la carpeta de <strong>spam</strong>.
    </p>
    <p class="text-muted small">El enlace expira en <strong>30 minutos</strong>.</p>

    <?php
    // Solo para desarrollo: mostrar el enlace directo
    // Eliminar este bloque en producción
    if (isset($_SESSION["token_dev"])): ?>
      <div class="alert alert-warning text-start small mt-3">
        <strong>🛠️ Modo desarrollo:</strong><br>
        <a href="/ProyectoLIS941/controllers/RecuperacionController.php?paso=3&token=<?php echo $_SESSION['token_dev']; ?>"
          class="text-break">
          Clic aquí para restablecer contraseña
        </a>
      </div>
    <?php unset($_SESSION["token_dev"]);
    endif; ?>
  </div>

  <?php elseif ($paso === "3"): ?>
  <!-- PASO 3: Nueva contraseña -->

  <div class="text-center mb-3">
    <i class="bi bi-lock-fill text-warning fs-1"></i>
    <h5 class="fw-bold mt-2">Nueva contraseña</h5>
    <p class="text-muted small">Ingresá y confirmá tu nueva contraseña.</p>
  </div>

  <form method="POST"
    action="/ProyectoLIS941/controllers/RecuperacionController.php?paso=3"
    novalidate>

    <input type="hidden" name="token"
      value="<?php echo htmlspecialchars($token_url); ?>">

    <div class="mb-3">
      <label class="form-label fw-semibold">Nueva contraseña</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
        <input type="password" name="nueva_clave" id="nuevaClave"
          class="form-control" placeholder="Mínimo 6 caracteres"
          minlength="6" required>
        <button type="button" class="btn btn-outline-secondary"
          onclick="togglePass('nuevaClave', this)">
          <i class="bi bi-eye"></i>
        </button>
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label fw-semibold">Confirmar contraseña</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
        <input type="password" name="confirmar_clave" id="confirmarClave"
          class="form-control" placeholder="Repetir contraseña" required>
        <button type="button" class="btn btn-outline-secondary"
          onclick="togglePass('confirmarClave', this)">
          <i class="bi bi-eye"></i>
        </button>
      </div>
    </div>

    <button type="submit" class="btn btn-warning w-100 fw-semibold">
      <i class="bi bi-check-circle me-1"></i>Guardar nueva contraseña
    </button>
  </form>

  <?php elseif ($paso === "exito"): ?>
  <!-- Éxito  -->

  <div class="text-center py-2">
    <i class="bi bi-shield-check text-success" style="font-size:3.5rem"></i>
    <h5 class="fw-bold mt-3">¡Contraseña actualizada!</h5>
    <p class="text-muted small mt-2">
      Tu contraseña fue restablecida correctamente.
      Ya podés iniciar sesión con tu nueva contraseña.
    </p>
    <a href="/ProyectoLIS941/views/auth/login.php"
      class="btn btn-warning w-100 fw-semibold mt-2">
      <i class="bi bi-box-arrow-in-right me-1"></i>Ir al inicio de sesión
    </a>
  </div>

  <?php endif; ?>

  <?php if (in_array($paso, ["1", "2"])): ?>
    <hr class="my-3">
    <div class="text-center">
      <a href="/ProyectoLIS941/views/auth/login.php"
        class="text-decoration-none small">
        <i class="bi bi-arrow-left me-1"></i>Volver al inicio de sesión
      </a>
    </div>
  <?php endif; ?>

</div><!-- /card -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePass(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon  = btn.querySelector("i");
    if (input.type === "password") {
        input.type = "text";
        icon.classList.replace("bi-eye", "bi-eye-slash");
    } else {
        input.type = "password";
        icon.classList.replace("bi-eye-slash", "bi-eye");
    }
}
</script>

</body>
</html>