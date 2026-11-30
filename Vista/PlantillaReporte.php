<?php
/**
 * PDF Report Template
 * Base layout and header/footer for FPDF reports.
 */

require_once __DIR__ . '/../Config/Sesion.php';
require_once __DIR__ . '/../Fpdf/fpdf.php';

$nombreAdmin = $usuarioActual['Nombre'] ?? ($_SESSION['usuario'] ?? 'Administrador');
$apellidoAdmin = $usuarioActual['apellido'] ?? '';

class PDF extends FPDF
{
    function Header()
    {
        $logoPath = __DIR__ . '/../imagenes/logopdf.jpg';
        if (file_exists($logoPath)) {
            $this->Image($logoPath, 10, 10, 30);
        }

        $this->SetFont('Arial', 'B', 16);
        $this->Cell(0, 10, 'MANOS DE LA PACHAMAMA - TURISMO', 0, 1, 'C');

        $this->SetFont('Arial', '', 11);
        $admin = (!empty($_SESSION['usuario']) ? $_SESSION['usuario'] : 'Sistema');
        $this->Cell(0, 8, utf8_decode('Generado por: ') . $admin, 0, 1, 'C');

        $this->Line(10, 42, 200, 42);

        $this->SetFont('Arial', 'I', 9);
        $this->Cell(0, 6, utf8_decode('Fecha de emision: ') . date('d/m/Y H:i'), 0, 1, 'C');
        $this->Ln(4);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, utf8_decode('Pagina ') . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}
?>