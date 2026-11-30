<?php
/**
 * Registered Activities Report
 * Generates downloadable PDF report of all registered tourism activities.
 */

require_once __DIR__ . '/../Config/Sesion.php';
verificarAdmin('../Vista/contenido.php');

require_once __DIR__ . '/../Vista/PlantillaReporte.php';

$conn = obtenerConexion();

$sql = "SELECT id_actividad, tituloAct FROM actividades ORDER BY id_actividad ASC";
$resultado = mysqli_query($conn, $sql);

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Ln(20);

$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 15, 'Listado de Actividades Registradas', 0, 1, 'C');

$pdf->SetFont('Arial', 'B', 8);
$pdf->Cell(35, 10, 'ID Actividad', 1, 0, 'C');
$pdf->Cell(145, 10, 'Nombre de la Actividad', 1, 1, 'C');

$pdf->SetFont('Arial', '', 8);

if ($resultado && mysqli_num_rows($resultado) > 0) {
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $pdf->Cell(35, 8, $fila['id_actividad'], 1, 0, 'C');
        $pdf->Cell(145, 8, substr($fila['tituloAct'], 0, 70), 1, 1, 'L');
    }
} else {
    $pdf->SetFont('Arial', 'I', 8);
    $pdf->Cell(180, 10, 'No hay actividades registradas en el sistema.', 1, 1, 'C');
}

$pdf->Output('D', 'Listado_Actividades_Registradas.pdf');
exit();
?>