<?php
/**
 * Sold Tickets Summary Report
 * Generates downloadable PDF report of total entrance tickets sold.
 */

require_once __DIR__ . '/../Config/Sesion.php';
verificarAdmin('../Vista/contenido.php');

require_once __DIR__ . '/../Vista/PlantillaReporte.php';

$conn = obtenerConexion();

$sql = "SELECT detalles FROM compras";
$resultado = mysqli_query($conn, $sql);

$totalEntradas = 0;
$entradasPorTipo = [];

if ($resultado) {
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $detalles = $fila['detalles'];
        $productos = json_decode($detalles, true);

        if (is_array($productos)) {
            foreach ($productos as $producto) {
                $nombre_servicio = $producto['nombre'] ?? '';
                $cantidad = (int)($producto['cantidad'] ?? 0);

                if (preg_match("/entrada|ticket|tour|pase/i", $nombre_servicio)) {
                    $totalEntradas += $cantidad;
                    if (!isset($entradasPorTipo[$nombre_servicio])) {
                        $entradasPorTipo[$nombre_servicio] = 0;
                    }
                    $entradasPorTipo[$nombre_servicio] += $cantidad;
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
$pdf->Cell(0, 15, 'Total de Entradas y Pases Vendidos', 0, 1, 'C');

$pdf->SetFont('Arial', 'B', 8);
$pdf->Cell(120, 10, 'Tipo de Entrada / Servicio', 1, 0, 'C');
$pdf->Cell(60, 10, 'Cantidad Vendida', 1, 1, 'C');

$pdf->SetFont('Arial', '', 8);

if (!empty($entradasPorTipo)) {
    foreach ($entradasPorTipo as $nombre => $cantidad) {
        $pdf->Cell(120, 8, substr($nombre, 0, 55), 1, 0, 'L');
        $pdf->Cell(60, 8, $cantidad, 1, 1, 'C');
    }
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(120, 10, 'TOTAL ENTRADAS VENDIDAS', 1, 0, 'R');
    $pdf->Cell(60, 10, $totalEntradas, 1, 1, 'C');
} else {
    $pdf->SetFont('Arial', 'I', 8);
    $pdf->Cell(180, 10, 'No se registraron ventas de entradas o pases turisticos.', 1, 1, 'C');
}

$pdf->Output('D', 'Total_Entradas_Vendidas.pdf');
exit();
?>