<?php
include("../Vista/PlantillaReporte.php");
include("../Config/LoginBD.php");

// Consulta SQL para obtener los detalles de todas las compras
$sql = "SELECT detalles FROM compras";

$resultado = mysqli_query($conn, $sql);

if ($resultado) {
    $entradas_vendidas = array();

    // Recorrer todas las compras y sumar la cantidad de entradas compradas
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $detalles = $fila['detalles'];
        $productos = json_decode($detalles, true); // Decodificar los detalles de la compra

        // Sumar la cantidad de entradas en esta compra
        foreach ($productos as $producto) {
            $nombre_servicio = $producto['nombre'];
            $cantidad = $producto['cantidad'];

            // Verificar si el nombre del servicio contiene alguna variación de la palabra "entrada"
            if (preg_match("/entrada/i", $nombre_servicio)) {
                if (isset($entradas_vendidas['total'])) {
                    $entradas_vendidas['total'] += $cantidad;
                } else {
                    $entradas_vendidas['total'] = $cantidad;
                }
            }
        }
    }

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
    $pdf->Cell(0, 15, 'Total de Entradas Vendidas', 0, 1, 'C');

    $pdf->SetFont('Arial', 'I', 8);
    $pdf->Cell(90, 10, 'Nombre del Servicio', 1, 0, 'C');
    $pdf->Cell(90, 10, 'Total de Entradas Vendidas', 1, 0, 'C');
    $pdf->Ln();

    // Mostrar el total de entradas vendidas en el reporte
    $pdf->SetFont('Arial', '', 8);
    $pdf->Cell(90, 10, 'Entradas', 1, 0, 'C');
    $pdf->Cell(90, 10, $entradas_vendidas['total'], 1, 0, 'C');
    $pdf->Ln();

    $pdf->Output('D', 'Total_Entradas_Vendidas.pdf');
} else {
    echo "Error en la consulta SQL: " . mysqli_error($conn);
}
?>
