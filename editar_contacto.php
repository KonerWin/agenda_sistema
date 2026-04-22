<?php
require_once "conexion.php";
session_start();

if (!isset($_SESSION['id'])) { header("Location: login.php"); exit(); }
if (!isset($_GET['id'])) { header("Location: agenda.php"); exit(); }

$id = $_GET['id'];
$sql_buscar = "SELECT * FROM direcciones WHERE id = ?";
$stmt = mysqli_prepare($conexion, $sql_buscar);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$contacto = mysqli_fetch_assoc($resultado);

if (!$contacto) { header("Location: agenda.php"); exit(); }

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $apellido = mysqli_real_escape_string($conexion, $_POST['apellido']);
    $telefono = mysqli_real_escape_string($conexion, $_POST['telefono']);
    $correo = mysqli_real_escape_string($conexion, $_POST['correo']);
    $direccion = mysqli_real_escape_string($conexion, $_POST['direccion']);

    $sql_up = "UPDATE direcciones SET nombre=?, apellido=?, telefono=?, correo=?, direccion=? WHERE id=?";
    $stmt_up = mysqli_prepare($conexion, $sql_up);
    mysqli_stmt_bind_param($stmt_up, "sssssi", $nombre, $apellido, $telefono, $correo, $direccion, $id);

    if (mysqli_stmt_execute($stmt_up)) {
        header("Location: agenda.php?msg=actualizado");
        exit();
    } else {
        $mensaje = "Error al actualizar.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar - Bootstrap Puro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

<div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="card shadow border-0 border-top border-primary border-5" style="max-width: 500px; width: 100%;">
        <div class="card-body p-4">
            
            <div class="text-center mb-4">
                <h3 class="fw-bold text-dark text-uppercase">Editar Contacto</h3>
                <p class="text-muted small">Modifica los campos necesarios</p>
            </div>

            <?php if ($mensaje): ?>
                <div class="alert alert-danger py-2 text-center border-0 small"><?php echo $mensaje; ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold text-secondary text-uppercase">Nombre</label>
                        <input type="text" name="nombre" class="form-control" value="<?php echo htmlspecialchars($contacto['nombre']); ?>" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold text-secondary text-uppercase">Apellido</label>
                        <input type="text" name="apellido" class="form-control" value="<?php echo htmlspecialchars($contacto['apellido']); ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary text-uppercase">Teléfono</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-primary border-end-0"><i class="fas fa-phone"></i></span>
                        <input type="text" name="telefono" class="form-control border-start-0 ps-0" value="<?php echo htmlspecialchars($contacto['telefono']); ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary text-uppercase">Correo</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-primary border-end-0"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="correo" class="form-control border-start-0 ps-0" value="<?php echo htmlspecialchars($contacto['correo']); ?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-secondary text-uppercase">Dirección</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-primary border-end-0"><i class="fas fa-map-marker-alt"></i></span>
                        <input type="text" name="direccion" class="form-control border-start-0 ps-0" value="<?php echo htmlspecialchars($contacto['direccion']); ?>">
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary fw-bold py-2 shadow-sm">
                        ACTUALIZAR DATOS
                    </button>
                    <a href="agenda.php" class="btn btn-link text-muted text-decoration-none small text-center">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>