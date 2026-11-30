<?php
/**
 * User Purchase History Report
 * Generates downloadable PDF report of the authenticated user's purchases.
 */

require_once __DIR__ . '/../Config/Sesion.php';
verificarSesion('../index.php');

require_once __DIR__ . '/../Vista/PlantillaReporte.php';

$conn = obtenerConexion();
$id_user = (int)($_SESSION['id_user'] ?? 0);

if ($id_user <= 0) {
    // Attempt lookup by session username
    $usuarioSesion = $_SESSION['usuario'] ?? '';
    $uStmt = mysqli_prepare($conn, "SELECT id_user FROM usuarios WHERE usuario = ? LIMIT 1");
    if ($uStmt) {
        mysqli_stmt_bind_param($uStmt, "s", $usuarioSesion);
        mysqli_stmt_execute($uStmt);
        $uRes = mysqli_stmt_get_result($uStmt);
        if ($uRes && $uRow = mysqli_fetch_assoc($uRes)) {
            $id_user = (int)$uRow['id_user'];
            $_SESSION['id_user'] = $id_user;
        }
        mysqli_stmt_close($uStmt);
    }
}

if ($id_user <= 0) {
    die("No se pudo identificar al usuario de la sesion actual.");
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT compras.id_compra, compras.id_user, compras.fecha_compra, compras.detalles, 
            usuarios.Nombre, usuarios.apellido, usuarios.correo, usuarios.cedula, usuarios.direccion
     FROM compras 
     INNER JOIN usuarios ON compras.id_user = usuarios.id_user
     WHERE usuarios.id_user = ?
     ORDER BY compras.fecha_compra DESC"
);

if (!$stmt) {
    die("Error al preparar la consulta de compras.");
}

mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

$compras = [];
while ($resultado && $fila = mysqli_fetch_assoc($resultado)) {
    $compras[] = $fila;
}
mysqli_stmt_close($stmt);

// If no purchases exist, retrieve user details directly for the header
$datos_usuario = [
    'Nombre'       => '',
    'apellido'     => '',
    'correo'       => '',
    'cedula'       => '',
    'direccion'    => '',
    'fecha_compra' => date('Y-m-d H:i:s')
];

if (!empty($compras)) {
    $datos_usuario = $compras[0];
} else {
    $uStmt = mysqli_prepare($conn, "SELECT Nombre, apellido, correo, cedula, direccion FROM usuarios WHERE id_user = ?");
    if ($uStmt) {
        mysqli_stmt_bind_param($uStmt, "i", $id_user);
        mysqli_stmt_execute($uStmt);
        $uRes = mysqli_stmt_get_result($uStmt);
        if ($uRes && $uRow = mysqli_fetch_assoc($uRes)) {
            $datos_usuario = array_merge($datos_usuario, $uRow);
        }
        mysqli_stmt_close($uStmt);
    }
}

$detalles_compras = [];
foreach ($compras as $compra) {
    $items = json_decode($compra['detalles'] ?? '[]', true);
    if (is_array($items)) {
        foreach ($items as $item) {
            $detalles_compras[] = $item;
        }
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Ln(20);

// User Information Header
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'Informacion del Usuario', 0, 1, 'C');
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(0, 7, 'Nombre: ' . ($datos_usuario['Nombre'] ?? '') . ' ' . ($datos_usuario['apellido'] ?? ''), 0, 1, 'L');
$pdf->Cell(0, 7, 'Correo: ' . ($datos_usuario['correo'] ?? ''), 0, 1, 'L');
$pdf->Cell(0, 7, 'Cedula: ' . ($datos_usuario['cedula'] ?? ''), 0, 1, 'L');
$pdf->Cell(0, 7, 'Direccion: ' . ($datos_usuario['direccion'] ?? ''), 0, 1, 'L');
$pdf->Cell(0, 7, 'Fecha Ultima Compra: ' . ($datos_usuario['fecha_compra'] ?? 'N/A'), 0, 1, 'L');
$pdf->Ln(5);

// Purchase Items Table
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'Detalle de Compras', 0, 1, 'C');
$pdf->SetFont('Arial', 'B', 8);
$pdf->Cell(30, 8, 'ID Servicio', 1, 0, 'C');
$pdf->Cell(65, 8, 'Nombre', 1, 0, 'C');
$pdf->Cell(25, 8, 'Precio', 1, 0, 'C');
$pdf->Cell(25, 8, 'Cantidad', 1, 0, 'C');
$pdf->Cell(35, 8, 'Total', 1, 1, 'C');

$total_global = 0.0;

if (!empty($detalles_compras)) {
    $pdf->SetFont('Arial', '', 8);
    foreach ($detalles_compras as $detalle) {
        $idServ = $detalle['id_servicio'] ?? '-';
        $nomServ = substr($detalle['nombre'] ?? '-', 0, 35);
        $precioUnit = (float)($detalle['precio'] ?? 0);
        $cant = (int)($detalle['cantidad'] ?? 0);
        $totalFila = (float)($detalle['total'] ?? ($precioUnit * $cant));

        $pdf->Cell(30, 7, $idServ, 1, 0, 'C');
        $pdf->Cell(65, 7, $nomServ, 1, 0, 'L');
        $pdf->Cell(25, 7, '$' . number_format($precioUnit, 2), 1, 0, 'R');
        $pdf->Cell(25, 7, $cant, 1, 0, 'C');
        $pdf->Cell(35, 7, '$' . number_format($totalFila, 2), 1, 1, 'R');

        $total_global += $totalFila;
    }
} else {
    $pdf->SetFont('Arial', 'I', 9);
    $pdf->Cell(180, 8, 'No se registraron compras previas para este usuario.', 1, 1, 'C');
}

$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Total global pagado: $' . number_format($total_global, 2), 0, 1, 'R');

$pdf->Output('D', 'Detalle_Compras_Usuario.pdf');
exit();
?>