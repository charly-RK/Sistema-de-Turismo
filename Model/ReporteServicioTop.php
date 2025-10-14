<?php
include("../Vista/PlantillaReporte.php");
include("../Config/LoginBD.php");

// Consulta SQL para obtener los detalles de todas las compras
$sql = "SELECT detalles FROM compras";

$resultado = mysqli_query($conn, $sql);

if ($resultado) {
    $servicios_vendidos = array();

    // Recorrer todas las compras y sumar la cantidad de cada servicio
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $detalles = $fila['detalles'];
        $productos = json_decode($detalles, true); // Decodificar los detalles de la compra

        // Sumar la cantidad de cada servicio en esta compra
        foreach ($productos as $producto) {
            $id_servicio = $producto['id_servicio'];
            $cantidad = $producto['cantidad'];

            if (isset($servicios_vendidos[$id_servicio])) {
                $servicios_vendidos[$id_servicio]['total_ventas'] += $cantidad;
            } else {
                // Obtener el nombre del servicio
                $query_nombre_servicio = "SELECT nombre FROM servicios WHERE id_servicio = $id_servicio";
                $resultado_nombre_servicio = mysqli_query($conn, $query_nombre_servicio);
                $fila_nombre_servicio = mysqli_fetch_assoc($resultado_nombre_servicio);
                $nombre_servicio = $fila_nombre_servicio['nombre'];

                $servicios_vendidos[$id_servicio] = array(
                    'nombre' => $nombre_servicio,
                    'total_ventas' => $cantidad
                );
            }
        }
    }

    // Encontrar el servicio más vendido
    $id_servicio_mas_vendido = array_search(max(array_column($servicios_vendidos, 'total_ventas')), array_column($servicios_vendidos, 'total_ventas'));
    $nombre_servicio_mas_vendido = $servicios_vendidos[$id_servicio_mas_vendido]['nombre'];
    $total_ventas_servicio_mas_vendido = $servicios_vendidos[$id_servicio_mas_vendido]['total_ventas'];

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
    $pdf->Cell(0, 15, 'Reporte del servicio más vendido', 0, 1, 'C');

    $pdf->SetFont('Arial', 'I', 8);
    $pdf->Cell(45, 10, 'ID del Servicio', 1, 0, 'C');
    $pdf->Cell(45, 10, 'Nombre del Servicio', 1, 0, 'C');
    $pdf->Cell(45, 10, 'Total de Ventas', 1, 0, 'C');
    $pdf->Ln();
    
    // Mostrar el servicio más vendido en el reporte
    $pdf->Cell(45, 10, $id_servicio_mas_vendido, 1, 0, 'C');
    $pdf->Cell(45, 10, $nombre_servicio_mas_vendido, 1, 0, 'C');
    $pdf->Cell(45, 10, $total_ventas_servicio_mas_vendido, 1, 0, 'C');
    $pdf->Ln();

    $pdf->Output('D', 'Reporte_Servicio_Mas_Vendido.pdf');
} else {
    echo "Error en la consulta SQL: " . mysqli_error($conn);
}
?>
