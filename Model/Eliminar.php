<?php
include('../Config/LoginBD.php');

$nombreServicio = $_GET['nombrePr'];

$sql = "DELETE FROM servicios WHERE nombre = '$nombreServicio';";
$ejecucion = mysqli_query($conn, $sql);

if ($ejecucion) {
    header("location:../Vista/Edid_Mod.php");
} else {
    echo "Error: Datos no eliminados.";
}
?>