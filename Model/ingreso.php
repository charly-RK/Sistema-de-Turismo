<?php

session_start();
include("../config/LoginBD.php");

if (mysqli_connect_errno()) {
    die("Falló la conexión a MySQL: " . mysqli_connect_error());
}

$message = '';
if (
    isset($_POST['nombreServicio']) &&
    isset($_FILES['imagenServicio']) &&
    isset($_POST['descripcionServicio']) &&
    isset($_POST['precioServicio']) &&
    isset($_POST['stockServicio']) &&
    isset($_POST['tipoServicio'])
) {
    // Recuperar los datos del formulario
    $nombre = $_POST['nombreServicio'];
    $descripcion = $_POST['descripcionServicio'];
    $precio = $_POST['precioServicio'];
    $stock_disponible = $_POST['stockServicio'];
    $categoria = $_POST['tipoServicio'];

    // Procesar la imagen recibida
    $imagen = $_FILES['imagenServicio']['name']; // Nombre del archivo
    $imagen_tmp = $_FILES['imagenServicio']['tmp_name']; // Ruta temporal del archivo
    $ruta_imagen = "../Img/" . $imagen; // Ruta donde se guardará la imagen

    // Mover la imagen temporal a la carpeta de uploads
    move_uploaded_file($imagen_tmp, $ruta_imagen);

    // Insertar los datos en la base de datos
    $sql = "INSERT INTO servicios (imagen, nombre, descripcion, precio, stock_disponible, tipoS) VALUES ('$imagen', '$nombre', '$descripcion', '$precio', '$stock_disponible', '$categoria')";
    
    // Ejecutar la consulta
    if (mysqli_query($conn, $sql)) {
        // La inserción fue exitosa
        $message = 'Servicio registrado correctamente';
    } else {
        // Ocurrió un error en la inserción
        $message = 'Error en la inserción: ' . mysqli_error($conn);
    }
} else {
    // Mostrar mensaje de error si no se recibieron todos los datos del formulario
    $message = 'Servicio no fue registrado';
}


header("Location: ../Vista/Reservas.php?message=" . urlencode($message));
exit;
?>
