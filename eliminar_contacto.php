<?php
require_once "conexion.php";
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $sql = "DELETE FROM direcciones WHERE id = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: agenda.php?msg=eliminado");
    } else {
        echo "Error al intentar eliminar el contacto.";
    }
    mysqli_stmt_close($stmt);
} else {
    header("Location: agenda.php");
}

mysqli_close($conexion);
?>