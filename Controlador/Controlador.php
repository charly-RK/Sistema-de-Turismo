<?php

$valorRecibido = $_GET['campo']; 
if($valorRecibido == 1)
    include("../Vista/contenido.php");
if($valorRecibido == 2)
include("../Vista/Mservicios.php");
if($valorRecibido == 3)
    include("../Vista/M_Actividades.php");
if($valorRecibido == 4)
    include("../Vista/Contactanos.php");
if($valorRecibido == 5)
    include("../Vista/Reservas.php");    
if($valorRecibido == 6)
    include("../Vista/Edid_Mod.php");    
if($valorRecibido == 7)
    include("../Vista/Actividades.php");    
if($valorRecibido == 8)
    include("../Vista/reportes.php"); 
if($valorRecibido == 9)
    include("../Vista/PerfilU.php"); 
if($valorRecibido == 10)
    include("../Vista/DetalleCompra.php"); 


?>