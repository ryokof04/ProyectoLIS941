<?php
// Protección: solo se accede desde EmpresaController.php
if (!isset($pendientes)) {
    die("Acceso directo no permitido.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Aprobación de Empresas — La Cuponera SV</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark px-4 py-2 d-flex justify-content-between">
  <span class="navbar-brand fw-bold fs-5">
    <i class="bi bi-ticket-perforated-fill text-warning me-2"></i>La Cuponera SV
  </span>
  <div class="d-flex align-items-center gap-3">
    <span class="text-white-50 small">
      <i class="bi bi-person-fill me-1"></i>
      <?php echo htmlspecialchars($_SESSION["usuario"]); ?>
    </span>
    <a href="/ProyectoLIS941/views/auth/logout.php" class="btn btn-outline-light btn-sm">
      Cerrar sesión
    </a>
  </div>
</nav>

<div class="container mt-4">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a href="/ProyectoLIS941/views/admin/dashboard.php">Dashboard</a>
      </li>
      <li class="breadcrumb-item active">Aprobación de Empresas</li>
    </ol>
  </nav>

  <!-- Título -->
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">
      <i class="bi bi-building-check me-2 text-warning"></i>
      Solicitudes de Registro de Empresas
    </h4>
    <span class="badge bg-warning text-dark fs-6">
      <?php echo count($pendientes); ?>
      pendiente<?php echo count($pendientes) !== 1 ? "s" : ""; ?>
    </span>
  </div>

  <!-- Mensaje de éxito -->
  <?php if ($mensaje): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i>
      <?php echo htmlspecialchars($mensaje); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <!-- Errores -->
  <?php if (!empty($errores)): ?>
    <div class="alert alert-danger" role="alert">
      <?php foreach ($errores as $e): ?>
        <div>
          <i class="bi bi-exclamation-triangle-fill me-1"></i>
          <?php echo htmlspecialchars($e); ?>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <!-- Info -->
  <div class="alert alert-info d-flex gap-2 py-2 small mb-4" role="alert">
    <i class="bi bi-info-circle-fill mt-1 flex-shrink-0"></i>
    <span>
      Al aprobar una empresa debe asignar el porcentaje de comisión
      que se cobrará sobre cada cupón vendido.
    </span>
  </div>

  <!-- Tabla: Pendientes -->
  <div class="card shadow-sm mb-4">
    <div class="card-header fw-semibold bg-white">
      <i class="bi bi-hourglass-split text-warning me-1"></i> Pendientes
      <span class="badge bg-warning text-dark ms-1"><?php echo count($pendientes); ?></span>
    </div>
    <div class="card-body p-0">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-dark">
          <tr>
            <th>#</th>
            <th>Nombre empresa</th>
            <th>NIT</th>
            <th>Correo</th>
            <th>Teléfono</th>
            <th>Fecha solicitud</th>
            <th class="text-center">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($pendientes)): ?>
            <tr>
              <td colspan="7" class="text-center text-muted py-4">
                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                No hay solicitudes pendientes.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($pendientes as $i => $emp): ?>
              <tr>
                <td><?php echo $i + 1; ?></td>
                <td><strong><?php echo htmlspecialchars($emp["nombre"]); ?></strong></td>
                <td><?php echo htmlspecialchars($emp["nit"]); ?></td>
                <td><?php echo htmlspecialchars($emp["correo"]); ?></td>
                <td><?php echo htmlspecialchars($emp["telefono"]); ?></td>
                <td><?php echo date("d/m/Y", strtotime($emp["created_at"])); ?></td>
                <td class="text-center">
                  <button class="btn btn-sm btn-outline-success me-1"
                    data-bs-toggle="modal"
                    data-bs-target="#modalAprobar"
                    data-id="<?php echo $emp['id']; ?>"
                    data-nombre="<?php echo htmlspecialchars($emp['nombre']); ?>">
                    <i class="bi bi-check-circle me-1"></i>Aprobar
                  </button>
                  <button class="btn btn-sm btn-outline-danger"
                    data-bs-toggle="modal"
                    data-bs-target="#modalRechazar"
                    data-id="<?php echo $emp['id']; ?>"
                    data-nombre="<?php echo htmlspecialchars($emp['nombre']); ?>">
                    <i class="bi bi-x-circle me-1"></i>Rechazar
                  </button>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Historial (aprobadas / rechazadas) -->
  <div class="accordion mb-5" id="historial">

    <!-- Aprobadas -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed fw-semibold"
          type="button" data-bs-toggle="collapse" data-bs-target="#colAprobadas">
          <i class="bi bi-check2-all text-success me-2"></i>Aprobadas
          <span class="badge bg-success ms-2"><?php echo count($aprobadas); ?></span>
        </button>
      </h2>
      <div id="colAprobadas" class="accordion-collapse collapse">
        <div class="accordion-body p-0">
          <table class="table table-sm align-middle mb-0">
            <thead class="table-light">
              <tr><th>Empresa</th><th>Correo</th><th>Comisión</th></tr>
            </thead>
            <tbody>
              <?php foreach ($aprobadas as $emp): ?>
                <tr>
                  <td><?php echo htmlspecialchars($emp["nombre"]); ?></td>
                  <td><?php echo htmlspecialchars($emp["correo"]); ?></td>
                  <td>
                    <span class="badge bg-success">
                      <?php echo $emp["porcentaje_comision"]; ?>%
                    </span>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Rechazadas -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed fw-semibold"
          type="button" data-bs-toggle="collapse" data-bs-target="#colRechazadas">
          <i class="bi bi-slash-circle text-danger me-2"></i>Rechazadas
          <span class="badge bg-danger ms-2"><?php echo count($rechazadas); ?></span>
        </button>
      </h2>
      <div id="colRechazadas" class="accordion-collapse collapse">
        <div class="accordion-body p-0">
          <table class="table table-sm align-middle mb-0">
            <thead class="table-light">
              <tr><th>Empresa</th><th>Correo</th><th>NIT</th></tr>
            </thead>
            <tbody>
              <?php foreach ($rechazadas as $emp): ?>
                <tr>
                  <td><?php echo htmlspecialchars($emp["nombre"]); ?></td>
                  <td><?php echo htmlspecialchars($emp["correo"]); ?></td>
                  <td><?php echo htmlspecialchars($emp["nit"]); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div><!-- /container -->

<!-- Modal: Aprobar -->
<div class="modal fade" id="modalAprobar" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">
          <i class="bi bi-check-circle-fill me-2"></i>Aprobar Empresa
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" action="/ProyectoLIS941/controllers/EmpresaController.php">
        <div class="modal-body">
          <p>Aprobando: <strong id="nombreAprobar"></strong></p>
          <input type="hidden" name="id"     id="idAprobar">
          <input type="hidden" name="accion" value="aprobar">
          <div class="mb-3">
            <label class="form-label fw-semibold">
              Porcentaje de comisión (%)<span class="text-danger">*</span>
            </label>
            <div class="input-group">
              <input type="number" name="comision" class="form-control"
                placeholder="Ej: 10" min="1" max="100" step="0.01" required>
              <span class="input-group-text">%</span>
            </div>
            <div class="form-text">
              Se cobrará sobre el precio de oferta de cada cupón vendido.
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            Cancelar
          </button>
          <button type="submit" class="btn btn-success">
            <i class="bi bi-check-circle me-1"></i>Confirmar aprobación
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal: Rechazar -->
<div class="modal fade" id="modalRechazar" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">
          <i class="bi bi-x-circle-fill me-2"></i>Rechazar Empresa
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" action="/ProyectoLIS941/controllers/EmpresaController.php">
        <div class="modal-body">
          <p>¿Confirmar rechazo de: <strong id="nombreRechazar"></strong>?</p>
          <input type="hidden" name="id"     id="idRechazar">
          <input type="hidden" name="accion" value="rechazar">
          <div class="alert alert-warning py-2 small">
            <i class="bi bi-exclamation-triangle me-1"></i>
            La empresa no podrá publicar ofertas en el sitio.
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            Cancelar
          </button>
          <button type="submit" class="btn btn-danger">
            <i class="bi bi-x-circle me-1"></i>Confirmar rechazo
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Pasar id y nombre al modal dinámicamente
document.getElementById("modalAprobar").addEventListener("show.bs.modal", function(e) {
    const btn = e.relatedTarget;
    document.getElementById("idAprobar").value       = btn.getAttribute("data-id");
    document.getElementById("nombreAprobar").textContent = btn.getAttribute("data-nombre");
});

document.getElementById("modalRechazar").addEventListener("show.bs.modal", function(e) {
    const btn = e.relatedTarget;
    document.getElementById("idRechazar").value       = btn.getAttribute("data-id");
    document.getElementById("nombreRechazar").textContent = btn.getAttribute("data-nombre");
});
</script>
</body>
</html>