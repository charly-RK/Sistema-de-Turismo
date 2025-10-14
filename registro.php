<?php
$servername = "localhost";
$username = "root";
$password = '';
$databasename = "turismo";

// Crear una conexión a la base de datos
$conn = mysqli_connect($servername, $username, $password, $databasename);

if (!$conn) {
    die("Conexión fallida: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['usuario']) && isset($_POST['nombre']) && isset($_POST['apellido']) && isset($_POST['correo']) && isset($_POST['contrasena'])) {
        $usuario = $_POST['usuario'];
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $correo = $_POST['correo'];
        $contrasena = $_POST['contrasena'];


        $usuario = trim($usuario);
        $nombre = trim($nombre);
        $apellido = trim($apellido);
        $correo = trim($correo);
        $contrasena = trim($contrasena);


        if (empty($usuario) || empty($nombre) || empty($apellido) || empty($correo) || empty($contrasena)) {
            $message1 = 'Por favor, complete todos los campos.';
            header("Location: index.php?message1=" . urlencode($message1));
            exit();
        }

        // Evitar problemas de inyección SQL
        $usuario = mysqli_real_escape_string($conn, $usuario);
        $nombre = mysqli_real_escape_string($conn, $nombre);
        $apellido = mysqli_real_escape_string($conn, $apellido);
        $correo = mysqli_real_escape_string($conn, $correo);
        //$contrasena = mysqli_real_escape_string($conn, $contrasena);

        $contrasena_encriptada = password_hash($contrasena, PASSWORD_DEFAULT);

        // Comprobar si el nombre de usuario o correo ya existen
        $query = "SELECT * FROM usuarios WHERE usuario = '$usuario' OR correo = '$correo'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                if ($row['usuario'] === $usuario) {
                    // Usuario ya registrado
                    $message2 = 'Usuario ya registrado, por favor inicia sesión.';
                }

                if ($row['correo'] === $correo) {
                    // Correo ya registrado, usa otro
                    $message1 = 'El correo ya está registrado, por favor usa otro correo.';
                }
            }

            header("Location: index.php?message1=" . urlencode($message1) . "&message2=" . urlencode($message2));
            exit();
        } else {
            // Insertar los datos en la tabla "usuarios" y establecer el rango a "usuario"
            $sql = "INSERT INTO usuarios (usuario, nombre, apellido, correo, contra, rango) VALUES ('$usuario', '$nombre', '$apellido', '$correo', '$contrasena_encriptada', 'usuario')";
            if (mysqli_query($conn, $sql)) {
                // Redirigir a la página de inicio de sesión con mensaje de éxito
                $message1 = 'Registro exitoso. Ahora puedes iniciar sesión con tu usuario y contraseña.';
                $message2 = 'Registro exitoso. Ahora puedes iniciar sesión con tu usuario y contraseña.';
                header("Location: index.php?message1=" . urlencode($message1) . "&message2=" . urlencode($message2));
            } else {
                echo "Error en el registro: " . mysqli_error($conn);
            }
        }
    } else {
        $message1 = 'Por favor, complete todos los campos.';
        header("Location: index.php?message1=" . urlencode($message1));
        exit();
    }
}


// Cerrar la conexión
mysqli_close($conn);
