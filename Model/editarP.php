<?php
session_start(); // Inicia la sesión
include("../config/LoginBD.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["editar_perfil"])) {
    // Procesar los datos del formulario
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $correo = $_POST["correo"];
    $direccion = $_POST["direccion"];
    $telefono = $_POST["telefono"];
    $cedula = $_POST["cedula"];

    // Subir la imagen de perfil
    $fotoU = null;
    if (isset($_FILES["fotoU"]) && $_FILES["fotoU"]["error"] === UPLOAD_ERR_OK) {
        $fotoU_tmp = $_FILES["fotoU"]["tmp_name"];
        $fotoU = "../img/" . $_FILES["fotoU"]["name"];
        move_uploaded_file($fotoU_tmp, $fotoU);
    }

    
    // Si el usuario ya existe en la tabla, realizaremos una actualización. De lo contrario, haremos una inserción.
    $usuario = $_SESSION['usuario'];

    $sql = "SELECT * FROM usuarios WHERE usuario = '$usuario'";
    $resultado = mysqli_query($conn, $sql);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        // El usuario ya existe, realizaremos una actualización
        $sql = "UPDATE usuarios SET Nombre='$nombre', apellido='$apellido', correo='$correo', direccion='$direccion', telefono='$telefono', cedula='$cedula'";
        if ($fotoU) {
            $sql .= ", fotoU='$fotoU'";
        }
        $sql .= " WHERE usuario = '$usuario'";
    } else {
        // El usuario no existe, realizaremos una inserción
        $sql = "INSERT INTO usuarios (usuario, Nombre, apellido, correo, direccion, telefono, cedula, fotoU) VALUES ('$usuario', '$nombre', '$apellido', '$correo', '$direccion', '$telefono', '$cedula', '$fotoU')";
    }

    if (mysqli_query($conn, $sql)) {
        // Datos actualizados o insertados correctamente
        $message = 'Perfil actualizado correctamente.';
    } else {
        // Ocurrió un error al actualizar o insertar los datos
        $message = 'Error al actualizar el perfil: ' . mysqli_error($conn);
    }
}

// Resto del código para redirigir y mostrar mensajes
header("Location: ../Vista/EditarPerfil.php?message=" . urlencode($message));
exit;
?>