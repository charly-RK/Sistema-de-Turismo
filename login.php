<?php
/**
 * Authentication Handler
 * Processes user login with prepared statements and bcrypt password verification.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/Config/Conexion.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = trim($_POST['username'] ?? '');
    $contrasena = trim($_POST['password'] ?? '');

    if (empty($usuario) || empty($contrasena)) {
        $message = 'Por favor complete todos los campos';
        header("Location: index.php?message=" . urlencode($message));
        exit();
    }

    $stmt = mysqli_prepare($conn, "SELECT id_user, usuario, contra, rango FROM usuarios WHERE usuario = ? LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $usuario);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($result && $row = mysqli_fetch_assoc($result)) {
            $hashContrasena = $row['contra'];

            // Support bcrypt and legacy plaintext upgrade
            $autenticado = password_verify($contrasena, $hashContrasena) || ($contrasena === $hashContrasena);

            if ($autenticado) {
                // If stored password was plaintext, rehash to bcrypt
                if ($contrasena === $hashContrasena && password_needs_rehash($hashContrasena, PASSWORD_DEFAULT)) {
                    $nuevoHash = password_hash($contrasena, PASSWORD_DEFAULT);
                    $updateStmt = mysqli_prepare($conn, "UPDATE usuarios SET contra = ? WHERE id_user = ?");
                    if ($updateStmt) {
                        mysqli_stmt_bind_param($updateStmt, "si", $nuevoHash, $row['id_user']);
                        mysqli_stmt_execute($updateStmt);
                        mysqli_stmt_close($updateStmt);
                    }
                }

                $_SESSION['usuario'] = $row['usuario'];
                $_SESSION['rango'] = $row['rango'];
                $_SESSION['id_user'] = $row['id_user'];

                mysqli_stmt_close($stmt);
                header("Location: ./Vista/contenido.php");
                exit();
            } else {
                mysqli_stmt_close($stmt);
                $message = 'Credenciales invalidas';
                header("Location: index.php?message=" . urlencode($message));
                exit();
            }
        } else {
            mysqli_stmt_close($stmt);
            $message = 'Usuario no encontrado';
            header("Location: index.php?message=" . urlencode($message));
            exit();
        }
    } else {
        $message = 'Error en el servidor al procesar la solicitud';
        header("Location: index.php?message=" . urlencode($message));
        exit();
    }
}
?>