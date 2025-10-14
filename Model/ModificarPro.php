<?php
$id=$_GET["id"];
session_start(); // Inicia la sesión
include("../Config/LoginBD.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["editar_producto"])) {
    // Procesar los datos del formulario

    $nombre = $_POST["nombre"];
    $descripcion = $_POST["descripcion"];
    $precio = $_POST["precio"];
    $categoria = $_POST["categoria"];
    $stock = $_POST["stock"];


    // Si el usuario ya existe en la tabla, realizaremos una actualización. De lo contrario, haremos una inserción.
    $usuario = $_SESSION['usuario'];

    $sql = "SELECT * FROM productos WHERE id_producto = '$id'";
    $resultado = mysqli_query($conn, $sql);

    if ($resultado && mysqli_num_rows($resultado) > 0) {

        $sql = "UPDATE productos SET nombre_producto='$nombre', descripcion='$descripcion', precio='$precio', categoria='$categoria', stock_disponible='$stock' where id_producto ='$id' ";

    } 

    if (mysqli_query($conn, $sql)) {
        // Datos actualizados o insertados correctamente
        $message = 'Producto actualizado correctamente.';
    } else {
        // Ocurrió un error al actualizar o insertar los datos
        $message = 'Error al actualizar el producto: ' . mysqli_error($conn);
    }
}

// Resto del código para redirigir y mostrar mensajes
header("Location: ../Vista/Modificar.php?id=$id&message=" . urlencode($message));

exit;
?>