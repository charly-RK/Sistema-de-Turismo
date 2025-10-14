<?php
// Incluye la plantilla para el reporte
include("../Vista/PlantillaReporte.php");

// Incluye el archivo de configuración de la base de datos
include("../Config/LoginBD.php");

// Consulta SQL para obtener los usuarios registrados
$sql = "SELECT * FROM usuarios ORDER BY id_user";

$resultado = mysqli_query($conn, $sql);

// Crea una instancia de la clase PDF
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Ln();
$pdf->Ln();
$pdf->Ln();
$pdf->Ln();

// Título del reporte
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 15, 'Reporte de Usuarios Registrados', 0, 1, 'C');

// Encabezados de las columnas
$pdf->SetFont('Arial', 'I', 8);
$pdf->Cell(15, 10, 'ID', 1, 0, 'C');
$pdf->Cell(20, 10, 'Rango', 1, 0, 'C');
$pdf->Cell(40, 10, 'Nombre', 1, 0, 'C');
$pdf->Cell(40, 10, 'Apellido', 1, 0, 'C');
$pdf->Cell(40, 10, 'Correo', 1, 0, 'C');
$pdf->Cell(25, 10, 'Telefono', 1, 0, 'C');
$pdf->Ln();

// Itera sobre los resultados y agrega cada fila al reporte
while ($mostrar = mysqli_fetch_array($resultado)) {
    $pdf->Cell(15, 10, $mostrar['id_user'], 1, 0, 'C');
    $pdf->Cell(20, 10, $mostrar['rango'], 1, 0, 'C');
    $pdf->Cell(40, 10, $mostrar['Nombre'], 1, 0, 'C');
    $pdf->Cell(40, 10, $mostrar['apellido'], 1, 0, 'C');
    $pdf->Cell(40, 10, $mostrar['correo'], 1, 0, 'C');
    $pdf->Cell(25, 10, $mostrar['telefono'], 1, 0, 'C');
    $pdf->Ln();
}

// Genera el archivo PDF y lo descarga
$pdf->Output('D', 'ReporteUsuarios.pdf');
?>
