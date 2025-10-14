<?php
include("../Vista/PlantillaReporte.php");
include("../Config/LoginBD.php");

// Consulta SQL para obtener todos los servicios de la categoría "comida"
$sql = "SELECT id_servicio, nombre, descripcion, precio FROM servicios WHERE tipoS LIKE '%comida%'";

$resultado = mysqli_query($conn, $sql);

if ($resultado) {
    // Generar el reporte en PDF
    $pdf = new PDF();
    $pdf->AliasNbPages();
    $pdf->AddPage();
    $pdf->Ln();
    $pdf->Ln();
    $pdf->Ln();
    $pdf->Ln();

    // Título del reporte
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(0, 15, 'Servicios de la categoría "Comida"', 0, 1, 'C');

    $pdf->SetFont('Arial', 'I', 8);
    $pdf->Cell(30, 10, 'ID', 1, 0, 'C');
    $pdf->Cell(60, 10, 'Nombre', 1, 0, 'C');
    $pdf->Cell(70, 10, 'Descripción', 1, 0, 'C');
    $pdf->Cell(30, 10, 'Precio', 1, 0, 'C');
    $pdf->Ln();

    // Mostrar todos los servicios de la categoría "comida" en el reporte
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $pdf->Cell(30, 10, $fila['id_servicio'], 1, 0, 'C');
        $pdf->Cell(60, 10, $fila['nombre'], 1, 0, 'C');
        $pdf->Cell(70, 10, $fila['descripcion'], 1, 0, 'C');
        $pdf->Cell(30, 10, $fila['precio'], 1, 0, 'C');
        $pdf->Ln();
    }

    $pdf->Output('D', 'Servicios_Comida.pdf');
} else {
    echo "Error en la consulta SQL: " . mysqli_error($conn);
}
?>
