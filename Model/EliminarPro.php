<?php   
//Insertar, eliminar
include('../Config./LoginBD.php');
$nombreP = $_GET['nombrePr'];
$sql = "delete  from productos where nombre_producto ='$nombreP' ;";
$ejecution= mysqli_query($conn,$sql); 
if($ejecution) header("location:../Vista/Editar_modificar.php");
else echo("Error: datos no eliminados..");

?>