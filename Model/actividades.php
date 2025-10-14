<?php
include("../config/LoginBD.php");

// Verificar si se pudo conectar a la base de datos
if (mysqli_connect_errno()) {
    die("Falló la conexión a MySQL: " . mysqli_connect_error());
}

// Verificar si se recibieron los datos del formulario
if (
    isset($_POST['tituloAct']) &&
    isset($_FILES['imagen_A']) &&
    isset($_FILES['imagenes_A']) &&
    isset($_POST['descripcion_A']) &&
    isset($_POST['normas_A'])
) {
    // Recuperar los datos del formulario
    $tituloAct = $_POST['tituloAct'];
    $descripcion_A = $_POST['descripcion_A'];
    $normas_A = $_POST['normas_A'];
    
    // Procesar la imagen de portada recibida
    $imagen_A = $_FILES['imagen_A']['name']; // Nombre del archivo
    $imagen_tmp_A = $_FILES['imagen_A']['tmp_name']; // Ruta temporal del archivo
    $ruta_imagen_A = "../Actividades/" . $imagen_A; // Ruta donde se guardará la imagen

    move_uploaded_file($imagen_tmp_A, $ruta_imagen_A);

    // Procesar las imágenes adicionales recibidas
    $imagenes_A = $_FILES['imagenes_A']; // Array de imágenes

    // Insertar los datos en la base de datos
    $sql = "INSERT INTO actividades (tituloAct, descripcion_A, normas_A, imagen_A) VALUES ('$tituloAct', '$descripcion_A', '$normas_A', '$ruta_imagen_A')";
    if (mysqli_query($conn, $sql)) {
        // La inserción fue exitosa
        $id_actividad = mysqli_insert_id($conn);

        // Procesar cada imagen y guardarla en la base de datos
        foreach($imagenes_A['tmp_name'] as $key => $tmp_name) {
            $imagen_name = $imagenes_A['name'][$key];
            $ruta_imagen = "../Actividades/" . $imagen_name;
            move_uploaded_file($tmp_name, $ruta_imagen);
            $sql_imagen = "INSERT INTO imagenes_actividad (id_actividad, imagen) VALUES ('$id_actividad', '$ruta_imagen')";
            mysqli_query($conn, $sql_imagen);
        }

        // Procesar los videos
        if(isset($_FILES['videos_A'])) {
            $videos_A = $_FILES['videos_A']; // Array de archivos de video
            foreach($videos_A['tmp_name'] as $video_key => $video_tmp_name) {
                $video_name = $videos_A['name'][$video_key];
                $ruta_video = "../Actividades/Videos/" . $video_name;
                move_uploaded_file($video_tmp_name, $ruta_video);
                $sql_video = "INSERT INTO videos_actividad (id_actividad, video_url) VALUES ('$id_actividad', '$ruta_video')";
                mysqli_query($conn, $sql_video);
            }
        }

        // Redirigir a la página de la actividad
        $message = 'Actividad registrada correctamente';
        header("Location: ../Vista/blogactividad.php?id=$id_actividad");
        exit();
    } else {
        // Ocurrió un error en la inserción
        $message = 'Error en la inserción: ' . mysqli_error($conn);
    }
} else {
    // Mostrar mensaje de error si no se recibieron todos los datos del formulario
    $message = 'Actividad no fue registrada';
}

// Redirigir a "Actividades.php" enviando el mensaje como parámetro en la URL
header("Location: ../Vista/Actividades.php?message=" . urlencode($message));
exit;
?>
