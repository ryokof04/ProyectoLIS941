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
  <title>Registro de Cliente — La Cuponera SV</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow p-4 col-md-6 mx-auto">

    <h3 class="text-center mb-4">
      <i class="bi bi-person-plus-fill text-success me-2"></i>Registro de Cliente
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

      <input type="hidden" name="tipo" value="cliente">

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
          placeholder="ejemplo@correo.com"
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

      <!-- Nombre -->
      <div class="mb-2">
        <label class="form-label fw-semibold small">
          Nombre <span class="text-danger">*</span>
        </label>
        <input class="form-control" name="nombre" placeholder="Nombre completo"
          value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>"
          required>
      </div>

      <!-- Apellidos -->
      <div class="mb-2">
        <label class="form-label fw-semibold small">
          Apellidos <span class="text-danger">*</span>
        </label>
        <input class="form-control" name="apellidos" placeholder="Apellidos"
          value="<?php echo htmlspecialchars($_POST['apellidos'] ?? ''); ?>"
          required>
      </div>

      <!-- DUI -->
      <div class="mb-2">
        <label class="form-label fw-semibold small">
          DUI <span class="text-danger">*</span>
        </label>
        <input class="form-control" name="dui" placeholder="00000000-0"
          maxlength="10"
          value="<?php echo htmlspecialchars($_POST['dui'] ?? ''); ?>"
          required>
        <div class="form-text">Formato: 00000000-0</div>
      </div>

      <!-- Fecha de nacimiento -->
      <div class="mb-3">
        <label class="form-label fw-semibold small">
          Fecha de nacimiento <span class="text-danger">*</span>
        </label>
        <input class="form-control" type="date" name="fecha_nacimiento"
          value="<?php echo htmlspecialchars($_POST['fecha_nacimiento'] ?? ''); ?>"
          max="<?php echo date('Y-m-d', strtotime('-18 years')); ?>"
          required>
        <div class="form-text">Debes ser mayor de 18 años.</div>
      </div>

      <div class="d-flex justify-content-between">
        <button class="btn btn-success fw-semibold">
          <i class="bi bi-person-check-fill me-1"></i>Registrar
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

// Formatear DUI automáticamente mientras escribe
document.querySelector("[name='dui']").addEventListener("input", function () {
    let val = this.value.replace(/[^0-9]/g, "");
    if (val.length > 8) {
        val = val.substring(0, 8) + "-" + val.substring(8, 9);
    }
    this.value = val;
});
</script>

</body>
</html>