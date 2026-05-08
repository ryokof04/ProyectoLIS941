<?php
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "admin") {
    header("Location: /ProyectoLIS941/index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin — La Cuponera SV</title>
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
      <span class="badge bg-danger ms-1">Admin</span>
    </span>
    <a href="/ProyectoLIS941/views/auth/logout.php"
      class="btn btn-outline-light btn-sm">Cerrar sesión</a>
  </div>
</nav>

<div class="container mt-4">

  <h4 class="fw-bold mb-1">
    Bienvenido, <?php echo htmlspecialchars($_SESSION["usuario"]); ?> 👋
  </h4>
  <p class="text-muted small mb-4">Panel de administración — La Cuponera SV</p>

  <div class="row g-3">

    <!-- Registrar Cliente -->
    <div class="col-md-3">
      <a href="/ProyectoLIS941/controllers/RegistroController.php?tipo=cliente"
        class="card text-decoration-none h-100 shadow-sm border-0
               text-center p-4 d-flex flex-column align-items-center
               justify-content-center card-accion">
        <i class="bi bi-person-plus-fill fs-2 text-success mb-2"></i>
        <span class="fw-semibold">Registrar Cliente</span>
      </a>
    </div>

    <!-- Registrar Empresa -->
    <div class="col-md-3">
      <a href="/ProyectoLIS941/controllers/RegistroController.php?tipo=empresa"
        class="card text-decoration-none h-100 shadow-sm border-0
               text-center p-4 d-flex flex-column align-items-center
               justify-content-center card-accion">
        <i class="bi bi-building-add fs-2 text-warning mb-2"></i>
        <span class="fw-semibold">Registrar Empresa</span>
      </a>
    </div>

    <!-- Aprobar Empresas -->
    <div class="col-md-3">
      <a href="/ProyectoLIS941/controllers/EmpresaController.php"
        class="card text-decoration-none h-100 shadow-sm border-0
               text-center p-4 d-flex flex-column align-items-center
               justify-content-center card-accion">
        <i class="bi bi-building-check fs-2 text-primary mb-2"></i>
        <span class="fw-semibold">Aprobar Empresas</span>
      </a>
    </div>

    <!-- Crear Admin -->
    <div class="col-md-3">
      <a href="/ProyectoLIS941/controllers/AdminController.php"
        class="card text-decoration-none h-100 shadow-sm border-0
               text-center p-4 d-flex flex-column align-items-center
               justify-content-center card-accion">
        <i class="bi bi-person-gear fs-2 text-danger mb-2"></i>
        <span class="fw-semibold">Crear Administrador</span>
      </a>
    </div>

  </div>
</div>

<style>
  .card-accion { transition: transform .15s, box-shadow .15s; color: #212529; }
  .card-accion:hover { transform: translateY(-3px); box-shadow: 0 6px 18px rgba(0,0,0,.12) !important; }
</style>

</body>
</html>