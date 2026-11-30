<?php
/**
 * Session Management and Access Control Middleware
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/Conexion.php';

$usuarioActual = null;
$rango = '';

if (!empty($_SESSION['usuario'])) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM usuarios WHERE usuario = ? LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $_SESSION['usuario']);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($res && $fila = mysqli_fetch_assoc($res)) {
            $usuarioActual = $fila;
            $rango = $fila['rango'] ?? '';
            $_SESSION['rango'] = $rango;
            $_SESSION['id_user'] = $fila['id_user'] ?? null;
        }
        mysqli_stmt_close($stmt);
    }
}

// Compatibility variable for legacy views expecting $usuario as an array
$usuario = $usuarioActual ?: [];

if (!function_exists('estaAutenticado')) {
    function estaAutenticado() {
        return !empty($_SESSION['usuario']);
    }
}

if (!function_exists('esAdmin')) {
    function esAdmin() {
        return estaAutenticado() && isset($_SESSION['rango']) && strtolower($_SESSION['rango']) === 'admin';
    }
}

if (!function_exists('verificarSesion')) {
    function verificarSesion($redirigir = '../index.php') {
        if (!estaAutenticado()) {
            header("Location: " . $redirigir);
            exit();
        }
    }
}

if (!function_exists('verificarAdmin')) {
    function verificarAdmin($redirigir = 'contenido.php') {
        verificarSesion('../index.php');
        if (!esAdmin()) {
            header("Location: " . $redirigir);
            exit();
        }
    }
}
?>