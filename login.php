<?php
$servername = "localhost";
$username = "root";
$password = '';
$databasename = "turismo";

// Crea una conexión a la base de datos
$conn = mysqli_connect($servername, $username, $password, $databasename);

if (!$conn) {
    die("Conexión fallida: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['username']) && isset($_POST['password'])) {
        $usuario = $_POST['username'];
        $contrasena = $_POST['password'];

        // Evitar problemas de inyección SQL
        $usuario = mysqli_real_escape_string($conn, $usuario);

        // Obtener el hash de la contraseña almacenada en la base de datos
        $sql = "SELECT contra FROM usuarios WHERE usuario='$usuario'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);
            $hashContraseña = $row['contra'];

            // Verificar si la contraseña ingresada coincide con el hash almacenado
            if (password_verify($contrasena, $hashContraseña)) {
                session_start(); // Inicia la sesión
                $_SESSION['usuario'] = $usuario;
                // Inicio de sesión exitoso, redirigir a conten.php
                header("Location: ./Vista/contenido.php");
                exit();
            } else {
                // Credenciales inválidas, redirigir a index.php con el mensaje como parámetro en la URL
                $message = 'Credenciales inválidas';
                header("Location: index.php?message=" . urlencode($message));
                exit();
            }
        } else {
            // Usuario no encontrado, redirigir a index.php con el mensaje como parámetro en la URL
            $message = 'Usuario no encontrado';
            header("Location: index.php?message=" . urlencode($message));
            exit();
        }
    }
}

// Cerrar la conexión
mysqli_close($conn);
