<?php
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "cliente") {
    header("Location: /ProyectoLIS941/index.php");
    exit();
}

require_once __DIR__ . "/../../config/conexion.php";

// Datos del cliente
$stmt = $pdo->prepare(
    "SELECT nombre, apellidos FROM usuarios WHERE id = ?"
);
$stmt->execute([$_SESSION["id"]]);
$cliente = $stmt->fetch(PDO::FETCH_ASSOC);

// Conteo de cupones comprados
$stmt2 = $pdo->prepare(
    "SELECT COUNT(*) FROM cupones WHERE id_cliente = ?"
);
$stmt2->execute([$_SESSION["id"]]);
$total_cupones = $stmt2->fetchColumn();

// Conteo de facturas
$stmt3 = $pdo->prepare(
    "SELECT COUNT(*) FROM facturas f
     JOIN compras c ON f.id_compra = c.id_compra
     WHERE c.id_cliente = ?"
);
$stmt3->execute([$_SESSION["id"]]);
$total_facturas = $stmt3->fetchColumn();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Mi cuenta — La Cuponera SV</title>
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
      <span class="badge bg-success ms-1">Cliente</span>
    </span>
    <a href="/ProyectoLIS941/views/auth/logout.php"
      class="btn btn-outline-light btn-sm">Cerrar sesión</a>
  </div>
</nav>

<div class="container mt-4">

  <!-- Saludo -->
  <h4 class="fw-bold mb-1">
    Hola, <?php echo htmlspecialchars($cliente["nombre"] . " " . $cliente["apellidos"]); ?> 👋
  </h4>
  <p class="text-muted small mb-4">¿Qué cupón vas a comprar hoy?</p>

  <!-- Tarjetas de resumen -->
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card border-0 shadow-sm text-center p-3">
        <i class="bi bi-ticket-perforated-fill text-warning fs-2 mb-1"></i>
        <div class="fs-3 fw-bold"><?php echo $total_cupones; ?></div>
        <div class="text-muted small">Cupones comprados</div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border-0 shadow-sm text-center p-3">
        <i class="bi bi-receipt text-success fs-2 mb-1"></i>
        <div class="fs-3 fw-bold"><?php echo $total_facturas; ?></div>
        <div class="text-muted small">Facturas generadas</div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border-0 shadow-sm text-center p-3">
        <i class="bi bi-star-fill text-primary fs-2 mb-1"></i>
        <div class="fs-3 fw-bold">
          <?php echo $total_cupones > 0 ? "Activo" : "Nuevo"; ?>
        </div>
        <div class="text-muted small">Estado de cuenta</div>
      </div>
    </div>
  </div>

  <!-- Acciones principales -->
  <h6 class="fw-bold text-muted text-uppercase small mb-3">¿Qué deseas hacer?</h6>
  <div class="row g-3">

    <!-- Ver cupones disponibles -->
    <div class="col-md-3">
      <a href="/ProyectoLIS941/views/public/index.php"
        class="card text-decoration-none h-100 shadow-sm border-0
               text-center p-4 d-flex flex-column align-items-center
               justify-content-center card-accion">
        <i class="bi bi-search fs-2 text-warning mb-2"></i>
        <span class="fw-semibold">Ver cupones</span>
        <span class="text-muted small mt-1">Explorar ofertas disponibles</span>
      </a>
    </div>

    <!-- Mis cupones comprados -->
    <div class="col-md-3">
      <a href="/ProyectoLIS941/views/cliente/mis_cupones.php"
        class="card text-decoration-none h-100 shadow-sm border-0
               text-center p-4 d-flex flex-column align-items-center
               justify-content-center card-accion">
        <i class="bi bi-ticket-perforated fs-2 text-success mb-2"></i>
        <span class="fw-semibold">Mis cupones</span>
        <span class="text-muted small mt-1">Historial de cupones comprados</span>
      </a>
    </div>

    <!-- Mis facturas -->
    <div class="col-md-3">
      <a href="/ProyectoLIS941/views/cliente/mis_facturas.php"
        class="card text-decoration-none h-100 shadow-sm border-0
               text-center p-4 d-flex flex-column align-items-center
               justify-content-center card-accion">
        <i class="bi bi-receipt fs-2 text-primary mb-2"></i>
        <span class="fw-semibold">Mis facturas</span>
        <span class="text-muted small mt-1">Ver comprobantes de pago</span>
      </a>
    </div>

    <!-- Mi perfil -->
    <div class="col-md-3">
      <a href="/ProyectoLIS941/views/cliente/mi_perfil.php"
        class="card text-decoration-none h-100 shadow-sm border-0
               text-center p-4 d-flex flex-column align-items-center
               justify-content-center card-accion">
        <i class="bi bi-person-circle fs-2 text-secondary mb-2"></i>
        <span class="fw-semibold">Mi perfil</span>
        <span class="text-muted small mt-1">Ver mis datos personales</span>
      </a>
    </div>

  </div>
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