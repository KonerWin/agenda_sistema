<?php
require_once "conexion.php";
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda - Bootstrap Puro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="bienvenida.php">
            <i class="fas fa-address-book me-2"></i>SISTEMA DE AGENDA
        </a>
        <div class="ms-auto d-flex align-items-center text-white">
            <small class="me-3 d-none d-sm-inline">
                <i class="fas fa-user-circle me-1"></i> <?php echo htmlspecialchars($_SESSION['nombre']); ?>
            </small>
            <a href="logout.php" class="btn btn-outline-light btn-sm fw-bold">SALIR</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="card shadow border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-secondary text-uppercase">Contactos Registrados</h5>
            <a href="nuevo_contacto.php" class="btn btn-danger fw-bold shadow-sm">
                <i class="fas fa-plus me-1"></i> NUEVO
            </a>
        </div>

        <div class="card-body p-0">
            <?php if (isset($_GET['msg'])): ?>
                <div class="alert alert-success m-3 py-2 border-0 shadow-sm small" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php 
                        if($_GET['msg'] == 'actualizado') echo "¡Contacto actualizado!";
                        if($_GET['msg'] == 'eliminado') echo "Contacto eliminado.";
                        if($_GET['msg'] == 'registrado') echo "¡Contacto guardado!";
                    ?>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-4">Nombre</th>
                            <th>Apellido</th>
                            <th>Teléfono</th>
                            <th>Correo</th>
                            <th>Dirección</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $sql = "SELECT * FROM direcciones";
                    $resultado = mysqli_query($conexion, $sql);

                    while ($row = mysqli_fetch_assoc($resultado)): ?>
                        <tr>
                            <td class="ps-4 fw-bold"><?php echo htmlspecialchars($row['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($row['apellido']); ?></td>
                            <td><?php echo htmlspecialchars($row['telefono']); ?></td>
                            <td><?php echo htmlspecialchars($row['correo']); ?></td>
                            <td><?php echo htmlspecialchars($row['direccion']); ?></td>
                            <td class="text-center pe-4">
                                <div class="btn-group shadow-sm">
                                    <a href="editar_contacto.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#del<?php echo $row['id']; ?>">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>

                                <div class="modal fade" id="del<?php echo $row['id']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-sm">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-body text-center p-4">
                                                <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                                                <h6 class="fw-bold">¿Eliminar contacto?</h6>
                                                <p class="small text-muted mb-4"><?php echo htmlspecialchars($row['nombre'] . " " . $row['apellido']); ?></p>
                                                <div class="d-flex gap-2">
                                                    <button type="button" class="btn btn-light w-100 border btn-sm" data-bs-dismiss="modal">No</button>
                                                    <a href="eliminar_contacto.php?id=<?php echo $row['id']; ?>" class="btn btn-danger w-100 btn-sm fw-bold">Sí, borrar</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; mysqli_close($conexion); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="mt-3 text-center">
        <a href="bienvenida.php" class="text-decoration-none text-muted small">
            <i class="fas fa-arrow-left me-1"></i> Volver al Menú Principal
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>