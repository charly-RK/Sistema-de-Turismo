<?php
include("../Vista/PlantillaReporte.php");
include("../Config/LoginBD.php");

// Verificar si hay un usuario en sesión
if (isset($_SESSION['id_user'])) {
    $id_user = $_SESSION['id_user'];
    
    // Consulta SQL para obtener la información de las compras del usuario en sesión
    $sql = "SELECT compras.id_compra, compras.id_user, compras.fecha_compra, compras.detalles, usuarios.Nombre, usuarios.apellido, usuarios.correo, usuarios.cedula, usuarios.direccion
            FROM compras 
            INNER JOIN usuarios ON compras.id_user = usuarios.id_user
            WHERE usuarios.id_user = $id_user";
    
    $resultado = mysqli_query($conn, $sql);

    if ($resultado) {
        // Almacenar los datos del usuario
        $datos_usuario = mysqli_fetch_assoc($resultado);

        // Inicializar array para almacenar detalles de las compras
        $detalles_compras = array();

        // Recorrer todas las compras del usuario
        while ($fila = mysqli_fetch_assoc($resultado)) {
            // Decodificar los detalles de la compra JSON y agregarlos al array de detalles de compras
            $detalles_compra = json_decode($fila['detalles'], true);
            foreach ($detalles_compra as $detalle) {
                $detalles_compras[] = $detalle;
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

        // Mostrar los datos del usuario
        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(0, 15, 'Información del Usuario', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(0, 10, 'Nombre: ' . $datos_usuario['Nombre'] . ' ' . $datos_usuario['apellido'], 0, 1, 'L');
        $pdf->Cell(0, 10, 'Correo: ' . $datos_usuario['correo'], 0, 1, 'L');
        $pdf->Cell(0, 10, 'Cédula: ' . $datos_usuario['cedula'], 0, 1, 'L');
        $pdf->Cell(0, 10, 'Dirección: ' . $datos_usuario['direccion'], 0, 1, 'L');
        $pdf->Cell(40, 10, 'Fecha y Hora: '. $datos_usuario['fecha_compra'], 0, 1, 'L');
        $pdf->Ln();

        // Mostrar los detalles de las compras del usuario
        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(0, 15, 'Detalle de Compras', 0, 1, 'C');
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(35, 10, 'ID Servicio', 1, 0, 'C');
        $pdf->Cell(45, 10, 'Nombre', 1, 0, 'C');
        $pdf->Cell(30, 10, 'Precio', 1, 0, 'C');
        $pdf->Cell(25, 10, 'Cantidad', 1, 0, 'C');
        $pdf->Cell(45, 10, 'Total', 1, 1, 'C');

        $total_global = 0; // Inicializar el total global

        for ($i = 0; $i < count($detalles_compras); $i++) {
            $detalle = $detalles_compras[$i];
            $pdf->SetFont('Arial', '', 8);
            $pdf->Cell(35, 10, $detalle['id_servicio'], 1, 0, 'C');
            $pdf->Cell(45, 10, $detalle['nombre'], 1, 0, 'C');
            $pdf->Cell(30, 10, $detalle['precio'], 1, 0, 'C');
            $pdf->Cell(25, 10, $detalle['cantidad'], 1, 0, 'C');
            $pdf->Cell(45, 10, $detalle['total'], 1, 1, 'C');

            // Agregar el total de esta compra al total global
            $total_global += $detalle['total'];
        }

        // Mostrar el total global
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'Total global a pagar: $' . number_format($total_global, 2), 0, 1, 'C');

        // Salida del PDF
        $pdf->Output('D', 'Detalle_Compras_Usuarios.pdf');
    } else {
        echo "Error en la consulta SQL: " . mysqli_error($conn);
    }
} else {
    echo "No hay una sesión de usuario activa.";
}
?>
