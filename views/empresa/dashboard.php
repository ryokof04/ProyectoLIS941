<?php
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "empresa") {
    header("Location: /ProyectoLIS941/index.php");
    exit();
}

// Verificar que la empresa esté aprobada
require_once __DIR__ . "/../../config/conexion.php";

$stmt = $pdo->prepare("SELECT estado, nombre, porcentaje_comision FROM usuarios WHERE id = ?");
$stmt->execute([$_SESSION["id"]]);
$empresa = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Empresa — La Cuponera SV</title>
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
      <i class="bi bi-building me-1"></i>
      <?php echo htmlspecialchars($_SESSION["usuario"]); ?>
      <span class="badge bg-warning text-dark ms-1">Empresa</span>
    </span>
    <a href="/ProyectoLIS941/views/auth/logout.php"
      class="btn btn-outline-light btn-sm">Cerrar sesión</a>
  </div>
</nav>

<div class="container mt-4">

  <h4 class="fw-bold mb-1">
    Bienvenido, <?php echo htmlspecialchars($empresa["nombre"]); ?> 👋
  </h4>
  <p class="text-muted small mb-4">Panel de empresa — La Cuponera SV</p>

  <?php if ($empresa["estado"] === "pendiente"): ?>
  <!-- Estado: pendiente de aprobación -->
  <div class="alert alert-warning d-flex gap-3 align-items-start" role="alert">
    <i class="bi bi-hourglass-split fs-4 flex-shrink-0 mt-1"></i>
    <div>
      <h6 class="fw-bold mb-1">Tu cuenta está pendiente de aprobación</h6>
      <p class="mb-0 small">
        El administrador revisará tu solicitud y te asignará un porcentaje de comisión.
        Una vez aprobada, podrás publicar ofertas en el sitio.
      </p>
    </div>
  </div>

  <?php elseif ($empresa["estado"] === "rechazada"): ?>
  <!-- Estado: rechazada -->
  <div class="alert alert-danger d-flex gap-3 align-items-start" role="alert">
    <i class="bi bi-x-circle-fill fs-4 flex-shrink-0 mt-1"></i>
    <div>
      <h6 class="fw-bold mb-1">Tu solicitud fue rechazada</h6>
      <p class="mb-0 small">
        El administrador rechazó tu solicitud de registro. Contactá al administrador
        para más información.
      </p>
    </div>
  </div>

  <?php elseif ($empresa["estado"] === "aprobada"): ?>
  <!-- Estado: aprobada — mostrar opciones -->

  <div class="alert alert-success d-flex gap-2 py-2 small mb-4" role="alert">
    <i class="bi bi-check-circle-fill mt-1 flex-shrink-0"></i>
    <span>
      Empresa aprobada. Tu comisión por cupón vendido es de
      <strong><?php echo $empresa["porcentaje_comision"]; ?>%</strong>.
    </span>
  </div>

  <div class="row g-3">

    <!-- Publicar oferta -->
    <div class="col-md-4">
      <a href="/ProyectoLIS941/views/empresa/crear_oferta.php"
        class="card text-decoration-none h-100 shadow-sm border-0
               text-center p-4 d-flex flex-column align-items-center
               justify-content-center card-accion">
        <i class="bi bi-plus-circle-fill fs-2 text-success mb-2"></i>
        <span class="fw-semibold">Publicar nueva oferta</span>
        <span class="text-muted small mt-1">Crear cupón de descuento</span>
      </a>
    </div>

    <!-- Mis ofertas -->
    <div class="col-md-4">
      <a href="/ProyectoLIS941/views/empresa/mis_ofertas.php"
        class="card text-decoration-none h-100 shadow-sm border-0
               text-center p-4 d-flex flex-column align-items-center
               justify-content-center card-accion">
        <i class="bi bi-ticket-perforated fs-2 text-warning mb-2"></i>
        <span class="fw-semibold">Mis ofertas</span>
        <span class="text-muted small mt-1">Ver y gestionar mis cupones</span>
      </a>
    </div>

    <!-- Cupones vendidos -->
    <div class="col-md-4">
      <a href="/ProyectoLIS941/views/empresa/cupones_vendidos.php"
        class="card text-decoration-none h-100 shadow-sm border-0
               text-center p-4 d-flex flex-column align-items-center
               justify-content-center card-accion">
        <i class="bi bi-graph-up-arrow fs-2 text-primary mb-2"></i>
        <span class="fw-semibold">Cupones vendidos</span>
        <span class="text-muted small mt-1">Historial de ventas</span>
      </a>
    </div>

  </div>
  <?php endif; ?>

</div>

<style>
  .card-accion {
    transition: transform .15s, box-shadow .15s;
    color: #212529;
  }
  .card-accion:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 18px rgba(0,0,0,.12) !important;
  }
</style>

</body>
</html>