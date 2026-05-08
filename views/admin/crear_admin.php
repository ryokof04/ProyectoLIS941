<?php
// Protección: solo se accede desde AdminController.php
if (!isset($errores)) {
    die("Acceso directo no permitido.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Crear Administrador — La Cuponera SV</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4 col-md-6 mx-auto">

        <h3 class="text-center mb-4">Crear Administrador</h3>

        <?php if ($mensaje): ?>
            <div class="alert alert-success py-2 small">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?php echo htmlspecialchars($mensaje); ?>
            </div>
        <?php endif; ?>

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

        <form method="POST" action="/ProyectoLIS941/controllers/AdminController.php">

            <input class="form-control mb-2" name="usuario" placeholder="Usuario"
                value="<?php echo htmlspecialchars($_POST['usuario'] ?? ''); ?>"
                required>
            <input class="form-control mb-2" type="email" name="correo" placeholder="Correo"
                value="<?php echo htmlspecialchars($_POST['correo'] ?? ''); ?>"
                required>
            <input class="form-control mb-3" type="password" name="clave"
                placeholder="Contraseña" required>

            <div class="d-flex justify-content-between">
                <button class="btn btn-danger">
                    <i class="bi bi-person-plus-fill me-1"></i>Crear Admin
                </button>
                <a href="/ProyectoLIS941/views/admin/dashboard.php"
                    class="btn btn-secondary">Cancelar</a>
            </div>

        </form>

    </div>
</div>

</body>
</html>