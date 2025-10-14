<?php
include("../Vista/PlantillaReporte.php");
include("../Config/LoginBD.php");

// Consulta SQL para obtener todas las actividades registradas
$sql = "SELECT id_actividad, tituloAct FROM actividades";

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
    $pdf->Cell(0, 15, 'Listado de Actividades Registradas', 0, 1, 'C');

    $pdf->SetFont('Arial', 'I', 8);
    $pdf->Cell(45, 10, 'ID de Actividad', 1, 0, 'C');
    $pdf->Cell(45, 10, 'Nombre de la Actividad', 1, 0, 'C');
    $pdf->Ln();
    
    // Mostrar todas las actividades en el reporte
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $pdf->Cell(45, 10, $fila['id_actividad'], 1, 0, 'C');
        $pdf->Cell(45, 10, $fila['tituloAct'], 1, 0, 'C');
        $pdf->Ln();
    }

    $pdf->Output('D', 'Listado_Actividades_Registradas.pdf');
} else {
    echo "Error en la consulta SQL: " . mysqli_error($conn);
}
?>