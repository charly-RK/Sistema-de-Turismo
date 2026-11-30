<?php
/**
 * Service Modification Handler
 * Updates service information with administrator access control and prepared statements.
 */

require_once __DIR__ . '/../Config/Sesion.php';
verificarAdmin('../Vista/contenido.php');

$conn = obtenerConexion();
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$message = '';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["editar_servicio"]) && $id > 0) {
    $nombre = trim($_POST["nombre"] ?? '');
    $descripcion = trim($_POST["descripcion"] ?? '');
    $precio = (float)($_POST["precio"] ?? 0.0);
    $categoria = trim($_POST["tipo"] ?? '');
    $stock = (int)($_POST["stock"] ?? 0);

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE servicios SET nombre = ?, descripcion = ?, precio = ?, tipoS = ?, stock_disponible = ? WHERE id_servicio = ?"
    );

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssdsii", $nombre, $descripcion, $precio, $categoria, $stock, $id);
        if (mysqli_stmt_execute($stmt)) {
            $message = 'Servicio actualizado correctamente.';
        } else {
            $message = 'Error al actualizar el servicio en la base de datos.';
        }
        mysqli_stmt_close($stmt);
    } else {
        $message = 'Error en la preparacion de la consulta.';
    }
}

header("Location: ../Vista/Modificar.php?id=" . urlencode($id) . "&message=" . urlencode($message));
exit();
?>