<?php
$id=$_GET["id"];
session_start(); // Inicia la sesión
include("../config/LoginBD.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["editar_servicio"])) {
    // Procesar los datos del formulario

    $nombre = $_POST["nombre"];
    $descripcion = $_POST["descripcion"];
    $precio = $_POST["precio"];
    $categoria = $_POST["tipo"];
    $stock = $_POST["stock"];


    // Si el servicio ya existe en la tabla, realizaremos una actualización. De lo contrario, haremos una inserción.
    $sql = "SELECT * FROM servicios WHERE id_servicio = '$id'";
    $resultado = mysqli_query($conn, $sql);

    if ($resultado && mysqli_num_rows($resultado) > 0) {

        $sql = "UPDATE servicios SET nombre='$nombre', descripcion='$descripcion', precio='$precio', tipoS='$categoria', stock_disponible='$stock' where id_servicio ='$id' ";

    } 

    if (mysqli_query($conn, $sql)) {
        // Datos actualizados o insertados correctamente
        $message = 'Servicio actualizado correctamente.';
    } else {
        // Ocurrió un error al actualizar o insertar los datos
        $message = 'Error al actualizar el servicio: ' . mysqli_error($conn);
    }
}

// Resto del código para redirigir y mostrar mensajes
header("Location: ../Vista/Modificar.php?id=$id&message=" . urlencode($message));

exit;
?>
