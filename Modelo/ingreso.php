<?php
/**
 * Service Ingestion Handler
 * Registers new tourism services with admin validation and prepared statements.
 */

require_once __DIR__ . '/../Config/Sesion.php';
verificarAdmin('../Vista/contenido.php');

$conn = obtenerConexion();
$message = '';

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    !empty($_POST['nombreServicio']) &&
    !empty($_POST['descripcionServicio']) &&
    isset($_POST['precioServicio']) &&
    isset($_POST['stockServicio']) &&
    !empty($_POST['tipoServicio'])
) {
    $nombre = trim($_POST['nombreServicio']);
    $descripcion = trim($_POST['descripcionServicio']);
    $precio = (float)$_POST['precioServicio'];
    $stock_disponible = (int)$_POST['stockServicio'];
    $categoria = trim($_POST['tipoServicio']);

    $imgDir = __DIR__ . '/../Img/';
    if (!is_dir($imgDir)) {
        mkdir($imgDir, 0755, true);
    }

    $nombreImagen = '';
    if (isset($_FILES['imagenServicio']) && $_FILES['imagenServicio']['error'] === UPLOAD_ERR_OK) {
        $nombreImagen = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', basename($_FILES['imagenServicio']['name']));
        move_uploaded_file($_FILES['imagenServicio']['tmp_name'], $imgDir . $nombreImagen);
    }

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO servicios (imagen, nombre, descripcion, precio, stock_disponible, tipoS) VALUES (?, ?, ?, ?, ?, ?)"
    );

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sssdis", $nombreImagen, $nombre, $descripcion, $precio, $stock_disponible, $categoria);
        if (mysqli_stmt_execute($stmt)) {
            $message = 'Servicio registrado correctamente';
        } else {
            $message = 'Error al registrar el servicio en la base de datos.';
        }
        mysqli_stmt_close($stmt);
    } else {
        $message = 'Error en la preparacion de la consulta.';
    }
} else {
    $message = 'Complete todos los campos requeridos para registrar el servicio.';
}

header("Location: ../Vista/Reservas.php?message=" . urlencode($message));
exit();
?>