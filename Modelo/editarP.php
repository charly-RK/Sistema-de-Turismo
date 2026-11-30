<?php
/**
 * User Profile Update Handler
 * Updates logged-in user profile details with prepared statements.
 */

require_once __DIR__ . '/../Config/Sesion.php';
verificarSesion('../index.php');

$conn = obtenerConexion();
$message = '';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["editar_perfil"])) {
    $usuario = $_SESSION['usuario'];
    $nombre = trim($_POST["nombre"] ?? '');
    $apellido = trim($_POST["apellido"] ?? '');
    $correo = trim($_POST["correo"] ?? '');
    $direccion = trim($_POST["direccion"] ?? '');
    $telefono = trim($_POST["telefono"] ?? '');
    $cedula = trim($_POST["cedula"] ?? '');

    $fotoU = null;
    if (isset($_FILES["fotoU"]) && $_FILES["fotoU"]["error"] === UPLOAD_ERR_OK) {
        $imgDir = __DIR__ . '/../img/';
        if (!is_dir($imgDir)) {
            mkdir($imgDir, 0755, true);
        }
        $nombreFoto = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', basename($_FILES["fotoU"]["name"]));
        $destino = $imgDir . $nombreFoto;
        if (move_uploaded_file($_FILES["fotoU"]["tmp_name"], $destino)) {
            $fotoU = '../img/' . $nombreFoto;
        }
    }

    if ($fotoU) {
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE usuarios SET Nombre = ?, apellido = ?, correo = ?, direccion = ?, telefono = ?, cedula = ?, fotoU = ? WHERE usuario = ?"
        );
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssssssss", $nombre, $apellido, $correo, $direccion, $telefono, $cedula, $fotoU, $usuario);
            if (mysqli_stmt_execute($stmt)) {
                $message = 'Perfil actualizado correctamente.';
            } else {
                $message = 'Error al actualizar el perfil.';
            }
            mysqli_stmt_close($stmt);
        }
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE usuarios SET Nombre = ?, apellido = ?, correo = ?, direccion = ?, telefono = ?, cedula = ? WHERE usuario = ?"
        );
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssssss", $nombre, $apellido, $correo, $direccion, $telefono, $cedula, $usuario);
            if (mysqli_stmt_execute($stmt)) {
                $message = 'Perfil actualizado correctamente.';
            } else {
                $message = 'Error al actualizar el perfil.';
            }
            mysqli_stmt_close($stmt);
        }
    }
}

header("Location: ../Vista/EditarPerfil.php?message=" . urlencode($message));
exit();
?>