<?php
/**
 * Top Selling Service Report
 * Generates downloadable PDF report of the most purchased service.
 */

require_once __DIR__ . '/../Config/Sesion.php';
verificarAdmin('../Vista/contenido.php');

require_once __DIR__ . '/../Vista/PlantillaReporte.php';

$conn = obtenerConexion();

$sql = "SELECT detalles FROM compras";
$resultado = mysqli_query($conn, $sql);

$servicios_vendidos = [];

if ($resultado) {
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $detalles = $fila['detalles'];
        $productos = json_decode($detalles, true);

        if (is_array($productos)) {
            foreach ($productos as $producto) {
                $id_servicio = (int)($producto['id_servicio'] ?? 0);
                $cantidad = (int)($producto['cantidad'] ?? 0);
                $nombre_fallback = $producto['nombre'] ?? 'Servicio ' . $id_servicio;

                if ($id_servicio <= 0 || $cantidad <= 0) {
                    continue;
                }

                if (isset($servicios_vendidos[$id_servicio])) {
                    $servicios_vendidos[$id_servicio]['total_ventas'] += $cantidad;
                } else {
                    $nombre_servicio = $nombre_fallback;
                    $stmtNom = mysqli_prepare($conn, "SELECT nombre FROM servicios WHERE id_servicio = ?");
                    if ($stmtNom) {
                        mysqli_stmt_bind_param($stmtNom, "i", $id_servicio);
                        mysqli_stmt_execute($stmtNom);
                        $resNom = mysqli_stmt_get_result($stmtNom);
                        if ($resNom && $rowNom = mysqli_fetch_assoc($resNom)) {
                            $nombre_servicio = $rowNom['nombre'];
                        }
                        mysqli_stmt_close($stmtNom);
                    }

                    $servicios_vendidos[$id_servicio] = [
                        'id_servicio'  => $id_servicio,
                        'nombre'       => $nombre_servicio,
                        'total_ventas' => $cantidad
                    ];
                }
            }
        }
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Ln(20);

$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 15, 'Reporte del Servicio Mas Vendido', 0, 1, 'C');

$pdf->SetFont('Arial', 'B', 8);
$pdf->Cell(35, 10, 'ID del Servicio', 1, 0, 'C');
$pdf->Cell(95, 10, 'Nombre del Servicio', 1, 0, 'C');
$pdf->Cell(50, 10, 'Total de Ventas', 1, 1, 'C');

if (!empty($servicios_vendidos)) {
    // Sort descending by total_ventas
    uasort($servicios_vendidos, function($a, $b) {
        return $b['total_ventas'] <=> $a['total_ventas'];
    });

    $topServicio = reset($servicios_vendidos);

    $pdf->SetFont('Arial', '', 8);
    $pdf->Cell(35, 10, $topServicio['id_servicio'], 1, 0, 'C');
    $pdf->Cell(95, 10, substr($topServicio['nombre'], 0, 45), 1, 0, 'L');
    $pdf->Cell(50, 10, $topServicio['total_ventas'], 1, 1, 'C');
} else {
    $pdf->SetFont('Arial', 'I', 8);
    $pdf->Cell(180, 10, 'No hay registros de compras de servicios en el sistema.', 1, 1, 'C');
}

$pdf->Output('D', 'Reporte_Servicio_Mas_Vendido.pdf');
exit();
?>