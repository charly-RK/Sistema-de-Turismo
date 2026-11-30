<?php
/**
 * Shopping Cart and Checkout Processor
 * Executes purchases using atomic database transactions and row-level stock locks.
 */

require_once __DIR__ . '/../Config/Sesion.php';
verificarSesion('../index.php');

$conn = obtenerConexion();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["productos"]) && is_array($_POST["productos"])) {
    $usuario = $_SESSION['usuario'];
    $id_usuario = $_SESSION['id_user'] ?? null;

    if (!$id_usuario) {
        $userStmt = mysqli_prepare($conn, "SELECT id_user FROM usuarios WHERE usuario = ? LIMIT 1");
        if ($userStmt) {
            mysqli_stmt_bind_param($userStmt, "s", $usuario);
            mysqli_stmt_execute($userStmt);
            $res = mysqli_stmt_get_result($userStmt);
            if ($res && $row = mysqli_fetch_assoc($res)) {
                $id_usuario = $row['id_user'];
                $_SESSION['id_user'] = $id_usuario;
            }
            mysqli_stmt_close($userStmt);
        }
    }

    if (!$id_usuario) {
        header("Location: ../index.php?message=" . urlencode("Sesion invalida. Inicie sesion nuevamente."));
        exit();
    }

    $detalles_compra = [];
    $total_compra = 0.0;

    // Begin database transaction for atomicity
    mysqli_begin_transaction($conn);

    try {
        $lockStmt = mysqli_prepare($conn, "SELECT stock_disponible, precio, nombre FROM servicios WHERE id_servicio = ? FOR UPDATE");
        $updateStockStmt = mysqli_prepare($conn, "UPDATE servicios SET stock_disponible = stock_disponible - ? WHERE id_servicio = ?");

        if (!$lockStmt || !$updateStockStmt) {
            throw new Exception("Error al preparar las consultas de inventario.");
        }

        foreach ($_POST["productos"] as $productoRaw) {
            $item = is_string($productoRaw) ? json_decode($productoRaw, true) : $productoRaw;
            if (!is_array($item) || empty($item["id_servicio"])) {
                continue;
            }

            $id_servicio = (int)$item["id_servicio"];
            $cantidad = isset($item["cantidad"]) ? (int)$item["cantidad"] : 1;
            if ($cantidad <= 0) {
                continue;
            }

            // Lock row and check stock
            mysqli_stmt_bind_param($lockStmt, "i", $id_servicio);
            mysqli_stmt_execute($lockStmt);
            $lockRes = mysqli_stmt_get_result($lockStmt);

            if (!$lockRes || !($filaServicio = mysqli_fetch_assoc($lockRes))) {
                throw new Exception("El servicio solicitado no existe.");
            }

            $stockActual = (int)$filaServicio['stock_disponible'];
            $precio = (float)$filaServicio['precio'];
            $nombre = $filaServicio['nombre'];

            if ($stockActual < $cantidad) {
                throw new Exception("Stock insuficiente para: " . htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'));
            }

            // Decrement stock
            mysqli_stmt_bind_param($updateStockStmt, "ii", $cantidad, $id_servicio);
            if (!mysqli_stmt_execute($updateStockStmt)) {
                throw new Exception("No se pudo actualizar el stock para " . htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'));
            }

            $subtotal = round($precio * $cantidad, 2);
            $total_compra += $subtotal;

            $detalles_compra[] = [
                'id_servicio' => $id_servicio,
                'nombre'      => $nombre,
                'precio'      => $precio,
                'cantidad'    => $cantidad,
                'total'       => $subtotal,
            ];
        }

        mysqli_stmt_close($lockStmt);
        mysqli_stmt_close($updateStockStmt);

        if (empty($detalles_compra)) {
            throw new Exception("El carrito de compras esta vacio.");
        }

        // Insert into compras
        $detalles_json = json_encode($detalles_compra, JSON_UNESCAPED_UNICODE);
        $insertCompra = mysqli_prepare($conn, "INSERT INTO compras (id_user, total, detalles) VALUES (?, ?, ?)");
        if (!$insertCompra) {
            throw new Exception("Error al preparar el registro de compra.");
        }

        mysqli_stmt_bind_param($insertCompra, "ids", $id_usuario, $total_compra, $detalles_json);
        if (!mysqli_stmt_execute($insertCompra)) {
            mysqli_stmt_close($insertCompra);
            throw new Exception("Error al registrar la orden de compra.");
        }
        mysqli_stmt_close($insertCompra);

        // Commit transaction
        mysqli_commit($conn);

        $mensaje = 'Su compra fue exitosa! Total: $' . number_format($total_compra, 2);
        header("Location: ../Vista/Mservicios.php?id=" . urlencode($id_usuario) . "&message=" . urlencode($mensaje));
        exit();

    } catch (Exception $e) {
        mysqli_rollback($conn);
        $errorMsg = $e->getMessage();
        header("Location: ../Vista/Mservicios.php?error=" . urlencode($errorMsg));
        exit();
    }
} else {
    header("Location: ../Vista/Mservicios.php");
    exit();
}
?>