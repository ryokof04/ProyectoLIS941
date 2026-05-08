<?php
// Protección: solo se accede desde RegistroController.php
if (!isset($errores)) {
    die("Acceso directo no permitido.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro de Empresa — La Cuponera SV</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow p-4 col-md-6 mx-auto">

    <h3 class="text-center mb-4">
      <i class="bi bi-building-add text-warning me-2"></i>Registro de Empresa
    </h3>

    <!-- Mensaje de éxito -->
    <?php if ($mensaje): ?>
      <div class="alert alert-success py-2 small">
        <i class="bi bi-check-circle-fill me-2"></i>
        <?php echo htmlspecialchars($mensaje); ?>
      </div>
    <?php endif; ?>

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

    <form method="POST" action="/ProyectoLIS941/controllers/RegistroController.php"
      novalidate>

      <input type="hidden" name="tipo" value="empresa">

      <!-- Usuario -->
      <div class="mb-2">
        <label class="form-label fw-semibold small">
          Usuario <span class="text-danger">*</span>
        </label>
        <input class="form-control" name="usuario" placeholder="Mínimo 4 caracteres"
          value="<?php echo htmlspecialchars($_POST['usuario'] ?? ''); ?>"
          required>
      </div>

      <!-- Correo -->
      <div class="mb-2">
        <label class="form-label fw-semibold small">
          Correo electrónico <span class="text-danger">*</span>
        </label>
        <input class="form-control" type="email" name="correo"
          placeholder="empresa@correo.com"
          value="<?php echo htmlspecialchars($_POST['correo'] ?? ''); ?>"
          required>
      </div>

      <!-- Contraseña -->
      <div class="mb-2">
        <label class="form-label fw-semibold small">
          Contraseña <span class="text-danger">*</span>
        </label>
        <div class="input-group">
          <input class="form-control" type="password" id="claveInput"
            name="clave" placeholder="Mínimo 6 caracteres" required>
          <button type="button" class="btn btn-outline-secondary"
            onclick="togglePass('claveInput', this)">
            <i class="bi bi-eye"></i>
          </button>
        </div>
      </div>

      <!-- Nombre empresa -->
      <div class="mb-2">
        <label class="form-label fw-semibold small">
          Nombre de la empresa <span class="text-danger">*</span>
        </label>
        <input class="form-control" name="nombre_empresa"
          placeholder="Nombre legal de la empresa"
          value="<?php echo htmlspecialchars($_POST['nombre_empresa'] ?? ''); ?>"
          required>
      </div>

      <!-- NIT -->
      <div class="mb-2">
        <label class="form-label fw-semibold small">
          NIT <span class="text-danger">*</span>
        </label>
        <input class="form-control" name="nit" placeholder="0000-000000-000-0"
          maxlength="17"
          value="<?php echo htmlspecialchars($_POST['nit'] ?? ''); ?>"
          required>
        <div class="form-text">Formato: 0000-000000-000-0</div>
      </div>

      <!-- Dirección -->
      <div class="mb-2">
        <label class="form-label fw-semibold small">
          Dirección <span class="text-danger">*</span>
        </label>
        <input class="form-control" name="direccion"
          placeholder="Dirección física de la empresa"
          value="<?php echo htmlspecialchars($_POST['direccion'] ?? ''); ?>"
          required>
      </div>

      <!-- Teléfono -->
      <div class="mb-3">
        <label class="form-label fw-semibold small">
          Teléfono <span class="text-danger">*</span>
        </label>
        <input class="form-control" name="telefono" placeholder="0000-0000"
          maxlength="9"
          value="<?php echo htmlspecialchars($_POST['telefono'] ?? ''); ?>"
          required>
        <div class="form-text">Formato: 0000-0000</div>
      </div>

      <!-- Info estado pendiente -->
      <div class="alert alert-warning d-flex gap-2 py-2 small mb-3">
        <i class="bi bi-hourglass-split mt-1 flex-shrink-0"></i>
        <span>
          Tu solicitud quedará en estado <strong>pendiente</strong> hasta
          que el administrador la apruebe. Recibirás acceso una vez aprobada.
        </span>
      </div>

      <div class="d-flex justify-content-between">
        <button class="btn btn-warning fw-semibold">
          <i class="bi bi-building-check me-1"></i>Registrar empresa
        </button>
        <a href="/ProyectoLIS941/views/admin/dashboard.php"
          class="btn btn-secondary">Cancelar</a>
      </div>

    </form>
  </div>
</div>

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

// Formatear NIT automáticamente mientras escribe
document.querySelector("[name='nit']").addEventListener("input", function () {
    let val = this.value.replace(/[^0-9]/g, "");
    let fmt = "";
    if (val.length > 0)  fmt  = val.substring(0, 4);
    if (val.length > 4)  fmt += "-" + val.substring(4, 10);
    if (val.length > 10) fmt += "-" + val.substring(10, 13);
    if (val.length > 13) fmt += "-" + val.substring(13, 14);
    this.value = fmt;
});

// Formatear teléfono automáticamente mientras escribe
document.querySelector("[name='telefono']").addEventListener("input", function () {
    let val = this.value.replace(/[^0-9]/g, "");
    if (val.length > 4) {
        val = val.substring(0, 4) + "-" + val.substring(4, 8);
    }
    this.value = val;
});
</script>

</body>
</html>