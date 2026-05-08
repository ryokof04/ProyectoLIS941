<!DOCTYPE html>
<html lang="es">
<head>
    <title>Login — La Cuponera SV</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-dark d-flex justify-content-center align-items-center vh-100">

<div class="card p-4 shadow" style="width: 380px;">

    <!-- Logo -->
    <div class="text-center mb-3">
        <i class="bi bi-ticket-perforated-fill text-warning fs-1"></i>
        <h4 class="fw-bold mt-1">La Cuponera SV</h4>
    </div>

    <!-- Errores del controlador -->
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

    <!-- Formulario -->
    <form method="POST" action="/ProyectoLIS941/controllers/AuthController.php">
        <div class="mb-2">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                <input class="form-control" name="usuario" placeholder="Usuario"
                    value="<?php echo htmlspecialchars($_POST['usuario'] ?? ''); ?>"
                    required>
            </div>
        </div>
        <div class="mb-3">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                <input class="form-control" type="password" name="clave"
                    placeholder="Contraseña" required>
            </div>
        </div>

        <button class="btn btn-primary w-100 fw-semibold">
            <i class="bi bi-box-arrow-in-right me-1"></i>Ingresar
        </button>
    </form>

    <!-- Enlace recuperar contraseña -->
    <div class="text-center mt-3">
        <a href="/ProyectoLIS941/controllers/RecuperacionController.php"
            class="text-decoration-none small">
            ¿Olvidaste tu contraseña?
        </a>
    </div>

</div>

</body>
</html>