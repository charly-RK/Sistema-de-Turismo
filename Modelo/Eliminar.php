<?php
/**
 * Service Deletion Handler
 * Requires administrator privileges and executes prepared statement.
 */

require_once __DIR__ . '/../Config/Sesion.php';
verificarAdmin('../Vista/contenido.php');

$conn = obtenerConexion();

if (isset($_GET['nombrePr']) && !empty($_GET['nombrePr'])) {
    $nombreServicio = trim($_GET['nombrePr']);
    $stmt = mysqli_prepare($conn, "DELETE FROM servicios WHERE nombre = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $nombreServicio);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
} elseif (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $idServicio = (int)$_GET['id'];
    $stmt = mysqli_prepare($conn, "DELETE FROM servicios WHERE id_servicio = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $idServicio);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

header("Location: ../Vista/Edid_Mod.php");
exit();
?>