<?php
/**
 * Main Application Navigation Controller
 * Dispatches requests to appropriate views based on whitelist routing.
 */

$valorRecibido = isset($_GET['campo']) ? (int)$_GET['campo'] : 1;

$rutas = [
    1  => __DIR__ . '/../Vista/contenido.php',
    2  => __DIR__ . '/../Vista/Mservicios.php',
    3  => __DIR__ . '/../Vista/M_Actividades.php',
    4  => __DIR__ . '/../Vista/Contactanos.php',
    5  => __DIR__ . '/../Vista/Reservas.php',
    6  => __DIR__ . '/../Vista/Edid_Mod.php',
    7  => __DIR__ . '/../Vista/Actividades.php',
    8  => __DIR__ . '/../Vista/reportes.php',
    9  => __DIR__ . '/../Vista/PerfilU.php',
    10 => __DIR__ . '/../Vista/DetalleCompra.php',
];

if (isset($rutas[$valorRecibido]) && file_exists($rutas[$valorRecibido])) {
    include $rutas[$valorRecibido];
} else {
    include $rutas[1];
}
?>