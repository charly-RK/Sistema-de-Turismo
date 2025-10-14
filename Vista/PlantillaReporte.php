<?php
session_start(); // Inicia la sesión

include("../Config/LoginBD.php");

if (isset($_SESSION['usuario'])) { // Verifica si la variable $_SESSION['usuario'] está establecida
    $usuario = $_SESSION['usuario'];
    $sql = "SELECT * FROM usuarios WHERE usuario = '$usuario'";
    $resultado = mysqli_query($conn, $sql);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $usuario = mysqli_fetch_assoc($resultado);
        // Obtener los datos del usuario
        $id_user = $usuario['id_user']; // Obtener el id_user
        $nombre = isset($usuario['Nombre']) ? $usuario['Nombre'] : '';
        $apellido = isset($usuario['apellido']) ? $usuario['apellido'] : '';
    }
}

$_SESSION['id_user'] = $id_user; // guarda el id_user en la sesión
$_SESSION['Nombre'] = $nombre; // guarda el nombre de la sesión
$_SESSION['apellido'] = $apellido; // guarda el apellido de la sesión
?>
<?php

require('../Fpdf/fpdf.php');
header('Content-Type: text/html; charset=utf-8');
class PDF extends FPDF
{
    // Cabecera de página
    function Header()
    {

        // Logo o nombre de la farmacia
        $this->Image('../imagenes/logopdf.jpg', 10, 10, 30);
        $this->SetFont('Arial', 'B', 17);

        $this->Cell(0, 10, 'MANOS DE LA PACHAMAMA', 0, 1, 'C');

        // Nombre del farmacéutico o responsable
        $this->SetFont('Arial', '', 12);
        $nombre = isset($_SESSION['Nombre']) ? $_SESSION['Nombre'] : 'Nombre no encontrado';
        $apellido = isset($_SESSION['apellido']) ? $_SESSION['apellido'] : 'Apellido no encontrado';
        $this->Cell(0, 10, utf8_decode('Administrador responsable: ') . $nombre . ' ' . $apellido, 0, 1, 'C');



        // Línea de separación
        $this->Line(10, 45, 200, 45);


        // Fecha del reporte
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 5, 'Fecha del reporte: ' . date('d/m/Y'), 0, 1, 'C');
    }


    // Pie de página
    function Footer()
    {

        // Posición a 1.5 cm del final
        $this->SetY(-25);

        // Fuente Arial itálica, tamaño 8
        $this->SetFont('Arial', 'I', 8);

        // Número de página y total de páginas
        $this->Cell(0, 10,  utf8_decode('Página ') . $this->PageNo() . ' de {nb}', 0, 1, 'C');


        // Información de contacto de la farmacia
        $this->Cell(0, 5,  utf8_decode('Dirección: Calle Principal #123, Riobamba'), 0, 'C');
        $this->Cell(0, 5, utf8_decode('Teléfono: (123) 456-7890  Email: ManodelaPachamama@gmail.com'), 0, 'C');

        // Línea de separación
        $this->Line(10, $this->GetY(), 200, $this->GetY());
    }
}
?>
