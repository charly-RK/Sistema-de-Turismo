<?php
include("../config/LoginBD.php");

// Verificar si se pudo conectar a la base de datos
if (mysqli_connect_errno()) {
    die("Falló la conexión a MySQL: " . mysqli_connect_error());
}

// Función para generar un ID aleatorio de producto
function generarIDProducto()
{
    global $conn;

    // Generar un número aleatorio en el rango de enteros con signo de 32 bits
    $id_producto = rand(-2147483648, 2147483647);

    // Comprobar si el ID está repetido y generar uno nuevo en caso necesario
    while (true) {
        $sql_check_id = "SELECT * FROM productos WHERE id_producto = '$id_producto'";
        $result_check_id = mysqli_query($conn, $sql_check_id);
        if (mysqli_num_rows($result_check_id) === 0) {
            // El ID no está repetido, se puede usar
            break;
        } else {
            // Generar un nuevo ID aleatorio
            $id_producto = rand(-2147483648, 2147483647);
        }
    }

    return $id_producto;
}

// Verificar si se recibieron los datos del formulario
if (
    isset($_POST['nombre']) &&
    isset($_FILES['imagen']) &&
    isset($_POST['descripcion']) &&
    isset($_POST['precio']) &&
    isset($_POST['stock_disponible']) &&
    isset($_POST['categoria'])
) {
    // Recuperar los datos del formulario
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock_disponible = $_POST['stock_disponible'];
    $categoria = $_POST['categoria'];

    // Procesar la imagen recibida
    $imagen = $_FILES['imagen']['name']; // Nombre del archivo
    $imagen_tmp = $_FILES['imagen']['tmp_name']; // Ruta temporal del archivo
    $ruta_imagen = "../imagen/" . $imagen; // Ruta donde se guardará la imagen

    // Mover la imagen temporal a la carpeta de uploads
    move_uploaded_file($imagen_tmp, $ruta_imagen);

    // Generar ID de producto aleatorio único
    $id_producto = generarIDProducto();

    // Comprobar si el ID está repetido y generar uno nuevo en caso necesario
    while (true) {
        $sql_check_id = "SELECT * FROM productos WHERE id_producto = '$id_producto'";
        $result_check_id = mysqli_query($conn, $sql_check_id); // Usar $conn en lugar de $conexion
        if (mysqli_num_rows($result_check_id) === 0) {
            // El ID no está repetido, se puede usar
            break;
        } else {
            // Generar un nuevo ID aleatorio
            $id_producto = generarIDProducto();
        }
    }
    
    // Insertar los datos en la base de datos
    $sql = "INSERT INTO productos (id_producto, nombre_producto, imagen, descripcion, precio, stock_disponible, categoria) VALUES ('$id_producto', '$nombre', '$imagen', '$descripcion', '$precio', '$stock_disponible', '$categoria')";
    if (mysqli_query($conn, $sql)) { // Usar $conn en lugar de $conexion
        // La inserción fue exitosa
        $message = 'Producto registrado correctamente';
    } else {
        // Ocurrió un error en la inserción
        $message = 'Error en la inserción: ' . mysqli_error($conn);
    }
} else {
    // Mostrar mensaje de error si no se recibieron todos los datos del formulario
    $message = 'Producto no fue registrado';
}

// Redirigir a "Insertar.php" enviando el mensaje como parámetro en la URL
header("Location: ../Vista/Restaurant.php?message=" . urlencode($message));
exit;
?>
