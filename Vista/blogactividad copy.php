<?php
session_start(); // Inicia la sesión

include("../config/LoginBD.php");

// Verificar si se recibió el ID de la actividad
if (isset($_GET['id'])) {
    $id_actividad = $_GET['id'];

    // Consultar la actividad en la base de datos
    $sql = "SELECT * FROM actividades WHERE id_actividad = $id_actividad";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $tituloAct = $row['tituloAct'];
        $descripcion_A = $row['descripcion_A'];
        $normas_A = $row['normas_A'];
        $imagen_A = $row['imagen_A'];
    } else {
        echo "No se encontró la actividad.";
        exit;
    }
} else {
    echo "ID de actividad no especificado.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $tituloAct; ?></title>
</head>

<header>
    <input type="checkbox" name="" id="chk1">
    <div class="logo">
        <img src="../imagenes/logo.png" alt="logo" />
    </div>


    <ul class="nav__links">
        <li><a href="../Controlador/Controlador.php?campo=1">Inicio</a></li>
        <li><a href="../Controlador/Controlador.php?campo=2">Servicios</a></li>

        <li><a href="../Controlador/Controlador.php?campo=3">Actividades</a></li>
        <li><a href="../Controlador/Controlador.php?campo=4">Contactanos</a></li>
        <li class="dropdown">
            <a href="#" class="dropbtn">Herramientas</a>
            <div class="dropdown-content">
                <a href="../Controlador/Controlador.php?campo=5">Registro de Servicios</a>
                <a href="../Controlador/Controlador.php?campo=6">Editar y eliminar</a>
                <a href="../Controlador/Controlador.php?campo=7">Añadir Actividades</a>
                <a href="../Controlador/Controlador.php?campo=8">Reportes</a>
            </div>
        <li>
            <a href="#"><i class="fa fa-facebook"></i></a>
            <a href="#"><i class="fa fa-twitter"></i></a>
            <a href="#"><i class="fa fa-instagram"></i></a>

        </li>
    </ul>



    <div class="menu">
        <label for="chk1">
            <i class="fa fa-bars"></i>
        </label>
    </div>

    <div class="login" onmouseover="showOptions()" onmouseout="hideOptions()">
        <span><i class="ri-user-3-fill"></i></span>
        <div class="options" id="optionsContainer">
            <a href="../Controlador/Controlador.php?campo=9">Perfil</a>
            <a href="../index.php">Salir</a>
        </div>
    </div>
</header>

<section class="Blog">
    <div class="container">
        <h1><?php echo $tituloAct; ?></h1>
        <img src="../Actividades/<?php echo $imagen_A; ?>" alt="<?php echo $tituloAct; ?>">
        <p class="description"><?php echo $descripcion_A; ?></p>
        <p class="rules"><?php echo $normas_A; ?></p>

        <!-- Sección de Galería -->
        <h2 style="text-align: center;">Galería</h2>
        <div class="gallery">
            <?php
            // Consultar imágenes de la galería
            $sql_imagenes = "SELECT imagen FROM imagenes_actividad WHERE id_actividad = $id_actividad";
            $result_imagenes = mysqli_query($conn, $sql_imagenes);
            if (mysqli_num_rows($result_imagenes) > 0) {
                while ($row_imagen = mysqli_fetch_assoc($result_imagenes)) {
                    echo '<img src="../Actividades/' . $row_imagen['imagen'] . '" alt="Imagen de la actividad">';
                }
            }
            ?>
        </div>

        <!-- Sección de Videos -->
        <h2 style="text-align: center;">Videos de la Actividad</h2>
        <div class="videos">
            <?php
            // Consultar videos de la actividad
            $sql_videos = "SELECT video_url FROM videos_actividad WHERE id_actividad = $id_actividad";
            $result_videos = mysqli_query($conn, $sql_videos);
            if (mysqli_num_rows($result_videos) > 0) {
                while ($row_video = mysqli_fetch_assoc($result_videos)) {
                    echo '<div class="video"><iframe src="' . $row_video['video_url'] . '" frameborder="0" allowfullscreen></iframe></div>';
                }
            }
            ?>
        </div>
    </div>
</section>


<style>
    .Blog {
        margin-top: 5%;
    }

    body {
        font-family: Arial, sans-serif;
        background-color: #f2f2f2;
        margin: 0;
        padding: 0;
    }

    .container {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    h1 {
        font-size: 32px;
        color: #333;
        margin-bottom: 20px;
        text-align: center;
    }

    img {
        max-width: 100%;
        border-radius: 10px;
        margin-bottom: 20px;
        display: block;
        margin-left: auto;
        margin-right: auto;
    }

    p {
        margin: 0 auto;
        width: 80%;
        font-size: 17px;
        color: #666;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .gallery {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
        justify-content: center;
    }

    .gallery img {
        max-width: calc(33.333% - 10px);
        border-radius: 5px;
        margin-bottom: 10px;
    }

    .video {
        margin: 0 auto;
        width: 80%;
        margin-bottom: 30px;
        text-align: center;
    }

    .video iframe {
        width: 100%;
        height: 400px;
        border-radius: 10px;
        display: block;
        margin-left: auto;
        margin-right: auto;
    }
</style>


</html>