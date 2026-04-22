<?php
session_start();
require_once "conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST["usuario"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if ($usuario === "" || $password === "") {
        $mensaje = "Complete todos los campos.";
    } else {
        $sql = "SELECT id, nombre, apellido, usuario, password, rol, estado FROM usuarios WHERE usuario = ?";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "s", $usuario);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        $fila = mysqli_fetch_assoc($resultado);

        if ($fila && $fila["estado"] === "ACTIVO" && password_verify($password, $fila["password"])) {
            $_SESSION["id"] = $fila["id"];
            $_SESSION["nombre"] = $fila["nombre"];
            $_SESSION["apellido"] = $fila["apellido"];
            $_SESSION["usuario"] = $fila["usuario"];
            $_SESSION["rol"] = $fila["rol"];

            mysqli_query($conexion, "UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = " . $fila['id']);
            header("Location: bienvenida.php");
            exit();
        } else {
            $mensaje = ($fila && $fila["estado"] !== "ACTIVO") ? "Usuario inactivo." : "Usuario o contraseña incorrectos.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bootstrap Puro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

<div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="card shadow-lg border-0 border-top border-danger border-5" style="max-width: 400px; width: 100%;">
        <div class="card-body p-5">
            
            <div class="text-center mb-4">
                <h2 class="fw-bold text-dark">BIENVENIDO</h2>
                <p class="text-muted small">Ingresa tus datos para continuar</p>
            </div>

            <?php if ($mensaje): ?>
                <div class="alert alert-danger py-2 text-center border-0 small">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo $mensaje; ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">USUARIO</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-danger border-end-0"><i class="fas fa-user"></i></span>
                        <input type="text" name="usuario" class="form-control border-start-0 ps-0" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-secondary">CONTRASEÑA</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-danger border-end-0"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" id="password" class="form-control border-start-0 border-end-0 ps-0" required>
                        <span class="input-group-text bg-white text-secondary border-start-0" style="cursor: pointer;" onclick="togglePassword()">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </span>
                    </div>
                </div>

                <button type="submit" class="btn btn-danger w-100 fw-bold py-2 shadow-sm">
                    INGRESAR AL SISTEMA
                </button>
            </form>

            <div class="text-center mt-4 pt-2">
                <p class="text-muted small mb-1">¿No tienes cuenta?</p>
                <a href="registro.php" class="text-danger fw-bold text-decoration-none">Regístrate ahora</a>
            </div>
        </div>
        <div class="card-footer bg-white border-0 text-center pb-4">
            <small class="text-muted opacity-50">&copy; 2026 Gestión de Agenda</small>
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