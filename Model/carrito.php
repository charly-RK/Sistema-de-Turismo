<?php
session_start();
include("../Config/LoginBD.php");

// Función para obtener el stock disponible de un servicio específico
function obtenerStockDisponible($servicio_id) {
    global $conn;
    $query = "SELECT stock_disponible FROM servicios WHERE id_servicio = '$servicio_id'";
    $resultado = mysqli_query($conn, $query);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $fila = mysqli_fetch_assoc($resultado);
        return $fila['stock_disponible'];
    }

    return 0;
}

// Variable global para almacenar los detalles de la compra
$detalles_compra = array();

// Función para añadir detalles de un servicio a la compra
function agregarDetalleCompra($id_servicio, $nombre, $precio, $cantidad, $total) {
    global $detalles_compra;
    $detalles_compra[] = array(
        'id_servicio' => $id_servicio,
        'nombre' => $nombre,
        'precio' => $precio,
        'cantidad' => $cantidad,
        'total' => $total
    );
}

// Procesar el formulario de compra
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["productos"])) {
    // Verificar si hay un usuario logueado
    if (isset($_SESSION['usuario'])) {
        // Obtener el ID del usuario basado en el nombre de usuario
        $usuario = $_SESSION['usuario'];
        $query = "SELECT id_user FROM usuarios WHERE usuario='$usuario'";
        $result = mysqli_query($conn, $query);
        
        if ($result && mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);
            $id_usuario = $row['id_user'];
            
            // Iterar sobre los productos para agregar detalles de la compra
            foreach ($_POST["productos"] as $producto) {
                $producto = json_decode($producto, true); // Decodificar el JSON a un array asociativo
                
                // Agregar detalles del producto a la compra
                agregarDetalleCompra(
                    $producto["id_servicio"],
                    $producto["nombre"],
                    $producto["precio"],
                    $producto["cantidad"],
                    $producto["total"]
                );
                
                // Actualizar el stock del servicio comprado
                $nuevo_stock = obtenerStockDisponible($producto["id_servicio"]) - $producto["cantidad"];
                $query = "UPDATE servicios SET stock_disponible = '$nuevo_stock' WHERE id_servicio = '{$producto['id_servicio']}'";
                $resultado = mysqli_query($conn, $query);
        
                // Verificar si la actualización fue exitosa
                if (!$resultado) {
                    // Manejar el error al actualizar el stock
                    $message = 'Error al actualizar el stock del servicio: ' . mysqli_error($conn);
                    exit();
                }
            }
        
            // Almacenar la compra en la base de datos
            $total_compra = array_sum(array_column($detalles_compra, 'total'));
            $detalles_json = json_encode($detalles_compra);
            $query = "INSERT INTO compras (id_user, total, detalles) 
                      VALUES ('$id_usuario', '$total_compra', '$detalles_json')";
            $resultado = mysqli_query($conn, $query);
            
            if (!$resultado) {
                // Manejar el error al insertar en la tabla de compras
                $message = 'Error al realizar la compra : ' . mysqli_error($conn);
                exit();
            }
        
            // Redireccionar a una página de éxito o mostrar un mensaje de éxito
            $message = '¡Su compra fue exitosa!';
            header("Location: ../Vista/Mservicios.php?id=$id_usuario&message=" . urlencode($message));
            exit();
        } else {
            // Manejar el caso en que no se encuentre el usuario en la base de datos
            $message = 'Error: No se pudo encontrar el usuario en la base de datos';
            exit();
        }
    } else {
        // Si no hay un usuario logueado, redirigir al usuario a la página de inicio de sesión
        header("Location: ../index.php");
        exit();
    }
}
?>
