<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenida - Sistema</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-danger shadow-sm mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">
            <i class="fas fa-address-book me-2"></i>SISTEMA DE AGENDA
        </a>
        <a href="logout.php" class="btn btn-outline-light btn-sm fw-bold">
            <i class="fas fa-sign-out-alt"></i> SALIR
        </a>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            
            <div class="card shadow border-0 rounded-4 overflow-hidden">
                <div class="bg-danger p-5 text-center">
                    <div class="bg-white text-danger d-inline-flex align-items-center justify-content-center rounded-circle shadow" style="width: 80px; height: 80px;">
                        <i class="fas fa-user-check fa-2x"></i>
                    </div>
                    <h3 class="text-white mt-3 fw-bold mb-0">¡Hola, <?php echo htmlspecialchars($_SESSION["nombre"]); ?>!</h3>
                    <small class="text-white opacity-75">Bienvenido de nuevo</small>
                </div>

                <div class="card-body p-4 text-center">
                    <div class="row g-3 mb-4">
                        <div class="col-6 border-end">
                            <label class="text-muted small fw-bold text-uppercase d-block">ID</label>
                            <span class="fw-bold text-dark">#<?php echo htmlspecialchars((string)$_SESSION["id"]); ?></span>
                        </div>
                        <div class="col-6">
                            <label class="text-muted small fw-bold text-uppercase d-block">Rol</label>
                            <span class="badge bg-danger rounded-pill"><?php echo htmlspecialchars($_SESSION["rol"]); ?></span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="text-muted small fw-bold text-uppercase d-block">Nombre Completo</label>
                        <span class="fs-5 fw-semibold"><?php echo htmlspecialchars($_SESSION["nombre"] . " " . $_SESSION["apellido"]); ?></span>
                    </div>

                    <div class="mb-2">
                        <label class="text-muted small fw-bold text-uppercase d-block">Usuario</label>
                        <span class="text-secondary">@<?php echo htmlspecialchars($_SESSION["usuario"]); ?></span>
                    </div>

                    <hr class="my-4 opacity-10">

                    <div class="d-grid">
                        <a href="agenda.php" class="btn btn-danger btn-lg py-3 fw-bold shadow-sm rounded-3">
                            <i class="fas fa-list-ul me-2"></i> VER AGENDA
                        </a>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4 text-muted small">
                &copy; 2026 Gestión de Contactos
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>