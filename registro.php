<?php
require_once "conexion.php";

$mensaje = "";
$tipo_alerta = "danger";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $apellido = trim($_POST["apellido"] ?? "");
    $usuario = trim($_POST["usuario"] ?? "");
    $password = trim($_POST["password"] ?? "");
    $rol = trim($_POST["rol"] ?? "");

    if ($nombre === "" || $apellido === "" || $usuario === "" || $password === "" || $rol === "") {
        $mensaje = "Todos los campos son obligatorios.";
    } else {
        $verifica = "SELECT id FROM usuarios WHERE usuario = ?";
        $stmt_verifica = mysqli_prepare($conexion, $verifica);
        mysqli_stmt_bind_param($stmt_verifica, "s", $usuario);
        mysqli_stmt_execute($stmt_verifica);
        $res_verifica = mysqli_stmt_get_result($stmt_verifica);

        if (mysqli_fetch_assoc($res_verifica)) {
            $mensaje = "El nombre de usuario ya existe.";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO usuarios (nombre, apellido, usuario, password, rol, estado) VALUES (?, ?, ?, ?, ?, 'ACTIVO')";
            $stmt = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param($stmt, "sssss", $nombre, $apellido, $usuario, $password_hash, $rol);

            if (mysqli_stmt_execute($stmt)) {
                $mensaje = "¡Usuario registrado correctamente!";
                $tipo_alerta = "success";
            } else {
                $mensaje = "Error al registrar: " . mysqli_error($conexion);
            }
            mysqli_stmt_close($stmt);
        }
        mysqli_stmt_close($stmt_verifica);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Bootstrap Puro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

<div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="card shadow-lg border-0 border-top border-danger border-5" style="max-width: 500px; width: 100%;">
        <div class="card-body p-4">
            
            <div class="text-center mb-4">
                <h2 class="fw-bold text-dark">CREAR CUENTA</h2>
                <p class="text-muted small">Completa los datos del nuevo usuario</p>
            </div>

            <?php if ($mensaje): ?>
                <div class="alert alert-<?php echo $tipo_alerta; ?> py-2 text-center border-0 small">
                    <i class="fas <?php echo $tipo_alerta == 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?> me-2"></i>
                    <?php echo htmlspecialchars($mensaje); ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary text-uppercase">Nombre</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-danger"><i class="fas fa-user"></i></span>
                            <input type="text" name="nombre" class="form-control" placeholder="Nombre" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary text-uppercase">Apellido</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-danger"><i class="fas fa-id-card"></i></span>
                            <input type="text" name="apellido" class="form-control" placeholder="Apellido" required>
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <label class="form-label small fw-bold text-secondary text-uppercase">Usuario</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-danger"><i class="fas fa-at"></i></span>
                        <input type="text" name="usuario" class="form-control" placeholder="nombre_usuario" required>
                    </div>
                </div>

                <div class="mt-3">
                    <label class="form-label small fw-bold text-secondary text-uppercase">Contraseña</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-danger"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" id="password" class="form-control border-end-0" placeholder="••••••••" required>
                        <span class="input-group-text bg-white text-secondary border-start-0" style="cursor: pointer;" onclick="togglePassword()">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </span>
                    </div>
                </div>

                <div class="mt-3 mb-4">
                    <label class="form-label small fw-bold text-secondary text-uppercase">Rol de Usuario</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-danger"><i class="fas fa-user-shield"></i></span>
                        <select name="rol" class="form-select" required>
                            <option value="" selected disabled>Seleccione...</option>
                            <option value="ADMIN">ADMIN</option>
                            <option value="DOCENTE">DOCENTE</option>
                            <option value="ESTUDIANTE">ESTUDIANTE</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-danger w-100 fw-bold py-2 shadow-sm">
                    REGISTRAR USUARIO
                </button>
            </form>

            <div class="text-center mt-4 pt-2">
                <a href="login.php" class="text-danger fw-bold text-decoration-none small">
                    <i class="fas fa-arrow-left me-1"></i> Volver al Login
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const pwd = document.getElementById('password');
    const icon = document.getElementById('toggleIcon');
    if (pwd.type === 'password') {
        pwd.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        pwd.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>