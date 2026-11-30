<?php
/**
 * User Profile View Component
 * Renders the authenticated user's profile card with sanitized output.
 */

require_once __DIR__ . '/../Config/Sesion.php';
verificarSesion('../index.php');

$conn = obtenerConexion();
$usuarioSesion = $_SESSION['usuario'] ?? '';

if (!empty($usuarioSesion)) {
    $stmt = mysqli_prepare($conn, "SELECT Nombre, apellido, correo, direccion, telefono, cedula, fotoU FROM usuarios WHERE usuario = ? LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $usuarioSesion);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);

        if ($res && $usuario = mysqli_fetch_assoc($res)) {
            $nombre = htmlspecialchars($usuario['Nombre'] ?? '', ENT_QUOTES, 'UTF-8');
            $apellido = htmlspecialchars($usuario['apellido'] ?? '', ENT_QUOTES, 'UTF-8');
            $correo = htmlspecialchars($usuario['correo'] ?? '', ENT_QUOTES, 'UTF-8');
            $direccion = htmlspecialchars($usuario['direccion'] ?? '', ENT_QUOTES, 'UTF-8');
            $telefono = htmlspecialchars($usuario['telefono'] ?? '', ENT_QUOTES, 'UTF-8');
            $cedula = htmlspecialchars($usuario['cedula'] ?? '', ENT_QUOTES, 'UTF-8');
            $fotoU = htmlspecialchars($usuario['fotoU'] ?? '', ENT_QUOTES, 'UTF-8');
?>
        <div class="profile-container">
            <div class="profile-image">
                <?php if (!empty($fotoU)) { ?>
                    <img src="<?php echo $fotoU; ?>" alt="Foto de <?php echo $nombre . ' ' . $apellido; ?>">
                <?php } else { ?>
                    <img src="../img/default_profile_image.jpg" alt="Foto de <?php echo $nombre . ' ' . $apellido; ?>">
                <?php } ?>
            </div>
            <div class="profile-details">
                <div class="profile-name"><?php echo $nombre . ' ' . $apellido; ?></div>
                <div class="pot1">
                    <div class="profile-email">Correo: <?php echo $correo; ?></div>
                    <div class="profile-address">Direccion: <?php echo $direccion; ?></div>
                    <div class="profile-phone">Telefono: <?php echo $telefono; ?></div>
                    <div class="profile-cedula">Cedula: <?php echo $cedula; ?></div>
                </div>
                <a href="../Vista/EditarPerfil.php" class="edit-button">Editar</a>
            </div>
        </div>
<?php
        } else {
            echo "<p class='error'>Error al obtener la informacion del usuario.</p>";
        }
        mysqli_stmt_close($stmt);
    }
} else {
    echo "<p class='error'>La sesion no esta activa.</p>";
}
?>