<?php
/**
 * Registered Users Report
 * Generates downloadable PDF report of registered users in the system.
 */

require_once __DIR__ . '/../Config/Sesion.php';
verificarAdmin('../Vista/contenido.php');

require_once __DIR__ . '/../Vista/PlantillaReporte.php';

$conn = obtenerConexion();

$sql = "SELECT id_user, usuario, rango, Nombre, apellido, correo, telefono FROM usuarios ORDER BY id_user ASC";
$resultado = mysqli_query($conn, $sql);

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Ln(20);

$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 15, 'Reporte de Usuarios Registrados', 0, 1, 'C');

$pdf->SetFont('Arial', 'B', 8);
$pdf->Cell(15, 10, 'ID', 1, 0, 'C');
$pdf->Cell(25, 10, 'Rango', 1, 0, 'C');
$pdf->Cell(45, 10, 'Nombre Completo', 1, 0, 'C');
$pdf->Cell(55, 10, 'Correo Electronico', 1, 0, 'C');
$pdf->Cell(40, 10, 'Telefono', 1, 1, 'C');

$pdf->SetFont('Arial', '', 8);

if ($resultado && mysqli_num_rows($resultado) > 0) {
    while ($mostrar = mysqli_fetch_assoc($resultado)) {
        $nombreCompleto = trim(($mostrar['Nombre'] ?? '') . ' ' . ($mostrar['apellido'] ?? ''));
        $pdf->Cell(15, 8, $mostrar['id_user'], 1, 0, 'C');
        $pdf->Cell(25, 8, $mostrar['rango'], 1, 0, 'C');
        $pdf->Cell(45, 8, substr($nombreCompleto, 0, 25), 1, 0, 'L');
        $pdf->Cell(55, 8, substr($mostrar['correo'] ?? '', 0, 30), 1, 0, 'L');
        $pdf->Cell(40, 8, substr($mostrar['telefono'] ?? 'N/A', 0, 15), 1, 1, 'C');
    }
} else {
    $pdf->SetFont('Arial', 'I', 8);
    $pdf->Cell(180, 10, 'No hay usuarios registrados en el sistema.', 1, 1, 'C');
}

$pdf->Output('D', 'ReporteUsuarios.pdf');
exit();
?>