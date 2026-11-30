<?php
/**
 * User Registration Handler
 * Processes user registration with prepared statements and bcrypt password hashing.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/Config/Conexion.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = trim($_POST['usuario'] ?? '');
    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $contrasena = trim($_POST['contrasena'] ?? '');

    if (empty($usuario) || empty($nombre) || empty($apellido) || empty($correo) || empty($contrasena)) {
        $message1 = 'Por favor, complete todos los campos.';
        header("Location: index.php?message1=" . urlencode($message1));
        exit();
    }

    // Check if username or email already exists
    $checkStmt = mysqli_prepare($conn, "SELECT usuario, correo FROM usuarios WHERE usuario = ? OR correo = ?");
    if ($checkStmt) {
        mysqli_stmt_bind_param($checkStmt, "ss", $usuario, $correo);
        mysqli_stmt_execute($checkStmt);
        $result = mysqli_stmt_get_result($checkStmt);

        $usuarioExiste = false;
        $correoExiste = false;

        while ($row = mysqli_fetch_assoc($result)) {
            if (strcasecmp($row['usuario'], $usuario) === 0) {
                $usuarioExiste = true;
            }
            if (strcasecmp($row['correo'], $correo) === 0) {
                $correoExiste = true;
            }
        }
        mysqli_stmt_close($checkStmt);

        if ($usuarioExiste || $correoExiste) {
            $msg1 = $correoExiste ? 'El correo ya esta registrado, por favor usa otro correo.' : '';
            $msg2 = $usuarioExiste ? 'Usuario ya registrado, por favor inicia sesion.' : '';
            header("Location: index.php?message1=" . urlencode($msg1) . "&message2=" . urlencode($msg2));
            exit();
        }

        // Hash password securely with BCRYPT
        $hashContrasena = password_hash($contrasena, PASSWORD_BCRYPT);
        $rangoPorDefecto = 'usuario';
        $vacio = '';

        $insertStmt = mysqli_prepare(
            $conn,
            "INSERT INTO usuarios (usuario, Nombre, apellido, correo, contra, rango, cedula, telefono, direccion) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        if ($insertStmt) {
            mysqli_stmt_bind_param(
                $insertStmt,
                "sssssssss",
                $usuario,
                $nombre,
                $apellido,
                $correo,
                $hashContrasena,
                $rangoPorDefecto,
                $vacio,
                $vacio,
                $vacio
            );

            if (mysqli_stmt_execute($insertStmt)) {
                mysqli_stmt_close($insertStmt);
                $msgExito = 'Registro exitoso. Ahora puedes iniciar sesion con tu usuario y contrasena.';
                header("Location: index.php?message2=" . urlencode($msgExito));
                exit();
            } else {
                mysqli_stmt_close($insertStmt);
                $msgError = 'Error al registrar el usuario en el sistema.';
                header("Location: index.php?message1=" . urlencode($msgError));
                exit();
            }
        }
    }

    $message1 = 'Error interno en el servidor.';
    header("Location: index.php?message1=" . urlencode($message1));
    exit();
}
?>