<?php
/**
 * Food & Beverage Services Report
 * Generates downloadable PDF report of food and dining services.
 */

require_once __DIR__ . '/../Config/Sesion.php';
verificarAdmin('../Vista/contenido.php');

require_once __DIR__ . '/../Vista/PlantillaReporte.php';

$conn = obtenerConexion();

$sql = "SELECT id_servicio, nombre, descripcion, precio FROM servicios WHERE tipoS LIKE '%comida%' OR tipoS LIKE '%gastronom%' OR tipoS LIKE '%alimento%' ORDER BY id_servicio ASC";
$resultado = mysqli_query($conn, $sql);

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Ln(20);

$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 15, 'Servicios de la Categoria "Comida / Gastronomia"', 0, 1, 'C');

$pdf->SetFont('Arial', 'B', 8);
$pdf->Cell(20, 10, 'ID', 1, 0, 'C');
$pdf->Cell(55, 10, 'Nombre', 1, 0, 'C');
$pdf->Cell(75, 10, 'Descripcion', 1, 0, 'C');
$pdf->Cell(30, 10, 'Precio', 1, 1, 'C');

$pdf->SetFont('Arial', '', 8);

if ($resultado && mysqli_num_rows($resultado) > 0) {
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $pdf->Cell(20, 8, $fila['id_servicio'], 1, 0, 'C');
        $pdf->Cell(55, 8, substr($fila['nombre'], 0, 30), 1, 0, 'L');
        $pdf->Cell(75, 8, substr($fila['descripcion'], 0, 45), 1, 0, 'L');
        $pdf->Cell(30, 8, '$' . number_format((float)$fila['precio'], 2), 1, 1, 'R');
    }
} else {
    $pdf->SetFont('Arial', 'I', 8);
    $pdf->Cell(180, 10, 'No hay servicios registrados en la categoria de gastronomia o comida.', 1, 1, 'C');
}

$pdf->Output('D', 'Servicios_Comida.pdf');
exit();
?>