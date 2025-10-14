<?php
//session_start(); // Inicia la sesión solo una vez

include("../config/LoginBD.php");

if (isset($_SESSION['usuario'])) { // Verifica si la variable $_SESSION['usuario'] está establecida
    $usuario = $_SESSION['usuario'];
    $sql = "SELECT * FROM usuarios WHERE usuario = '$usuario'";
    $resultado = mysqli_query($conn, $sql);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $usuario = mysqli_fetch_assoc($resultado);
        // Obtener los datos del usuario
        $nombre = isset($usuario['Nombre']) ? $usuario['Nombre'] : '';
        $apellido = isset($usuario['apellido']) ? $usuario['apellido'] : '';
        $correo = isset($usuario['correo']) ? $usuario['correo'] : '';
        $direccion = isset($usuario['direccion']) ? $usuario['direccion'] : '';
        $telefono = isset($usuario['telefono']) ? $usuario['telefono'] : '';
        $cedula = isset($usuario['cedula']) ? $usuario['cedula'] : '';
        $fotoU = isset($usuario['fotoU']) ? $usuario['fotoU'] : '';
        // Puedes agregar más campos del usuario según sea necesario
?>

        <div class="profile-container">
            <div class="profile-image">
                <?php if (!empty($fotoU)) { ?>
                    <!-- Muestra la imagen del perfil si está disponible -->
                    <img src="<?php echo $fotoU; ?>" alt="Foto de <?php echo $nombre . ' ' . $apellido; ?>">
                <?php } else { ?>
                    <!-- Si no hay imagen, muestra una imagen por defecto -->
                    <img src="../img/default_profile_image.jpg" alt="Foto de <?php echo $nombre . ' ' . $apellido; ?>">
                <?php } ?>
            </div>
            <div class="profile-details">
                <div class="profile-name"> <?php echo $nombre; ?> <?php echo $apellido; ?></div>
                <div class="pot1">
                    <div class="profile-email">Correo: <?php echo $correo; ?></div>
                    <div class="profile-address">Dirección: <?php echo $direccion; ?></div>
                    <div class="profile-phone">Teléfono: <?php echo $telefono; ?></div>
                    <div class="profile-cedula">Cédula: <?php echo $cedula; ?></div>
                </div>
                <!-- Puedes agregar más detalles del perfil aquí -->
                <a href="../Vista/EditarPerfil.php" class="edit-button">Editar</a>
            </div>
        </div>

<?php
    } else {
        echo "Error al obtener la información del usuario.";
    }
} else {
    echo "La sesión no ha sido iniciada o el usuario no está establecido.";
}

?>

