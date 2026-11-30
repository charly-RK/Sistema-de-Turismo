<?php
/**
 * Activity Creation Handler
 * Handles activity uploads, images, and videos with admin privileges and prepared statements.
 */

require_once __DIR__ . '/../Config/Sesion.php';
verificarAdmin('../Vista/contenido.php');

$conn = obtenerConexion();
$message = '';

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    !empty($_POST['tituloAct']) &&
    !empty($_POST['descripcion_A']) &&
    !empty($_POST['normas_A'])
) {
    $tituloAct = trim($_POST['tituloAct']);
    $descripcion_A = trim($_POST['descripcion_A']);
    $normas_A = trim($_POST['normas_A']);

    $uploadDir = __DIR__ . '/../Actividades/';
    $videosDir = __DIR__ . '/../Actividades/Videos/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    if (!is_dir($videosDir)) {
        mkdir($videosDir, 0755, true);
    }

    $ruta_imagen_A = '';
    if (isset($_FILES['imagen_A']) && $_FILES['imagen_A']['error'] === UPLOAD_ERR_OK) {
        $nombreLimpio = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', basename($_FILES['imagen_A']['name']));
        $destino = $uploadDir . $nombreLimpio;
        if (move_uploaded_file($_FILES['imagen_A']['tmp_name'], $destino)) {
            $ruta_imagen_A = '../Actividades/' . $nombreLimpio;
        }
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO actividades (tituloAct, descripcion_A, normas_A, imagen_A) VALUES (?, ?, ?, ?)");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssss", $tituloAct, $descripcion_A, $normas_A, $ruta_imagen_A);
        if (mysqli_stmt_execute($stmt)) {
            $id_actividad = mysqli_insert_id($conn);
            mysqli_stmt_close($stmt);

            // Handle multiple images
            if (isset($_FILES['imagenes_A']) && is_array($_FILES['imagenes_A']['name'])) {
                $imgStmt = mysqli_prepare($conn, "INSERT INTO imagenes_actividad (id_actividad, imagen) VALUES (?, ?)");
                if ($imgStmt) {
                    foreach ($_FILES['imagenes_A']['tmp_name'] as $key => $tmpName) {
                        if (!empty($tmpName) && $_FILES['imagenes_A']['error'][$key] === UPLOAD_ERR_OK) {
                            $subName = time() . '_' . $key . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', basename($_FILES['imagenes_A']['name'][$key]));
                            $subDestino = $uploadDir . $subName;
                            if (move_uploaded_file($tmpName, $subDestino)) {
                                $subRuta = '../Actividades/' . $subName;
                                mysqli_stmt_bind_param($imgStmt, "is", $id_actividad, $subRuta);
                                mysqli_stmt_execute($imgStmt);
                            }
                        }
                    }
                    mysqli_stmt_close($imgStmt);
                }
            }

            // Handle multiple videos
            if (isset($_FILES['videos_A']) && is_array($_FILES['videos_A']['name'])) {
                $vidStmt = mysqli_prepare($conn, "INSERT INTO videos_actividad (id_actividad, video_url) VALUES (?, ?)");
                if ($vidStmt) {
                    foreach ($_FILES['videos_A']['tmp_name'] as $vKey => $vTmpName) {
                        if (!empty($vTmpName) && $_FILES['videos_A']['error'][$vKey] === UPLOAD_ERR_OK) {
                            $vidName = time() . '_' . $vKey . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', basename($_FILES['videos_A']['name'][$vKey]));
                            $vidDestino = $videosDir . $vidName;
                            if (move_uploaded_file($vTmpName, $vidDestino)) {
                                $vidRuta = '../Actividades/Videos/' . $vidName;
                                mysqli_stmt_bind_param($vidStmt, "is", $id_actividad, $vidRuta);
                                mysqli_stmt_execute($vidStmt);
                            }
                        }
                    }
                    mysqli_stmt_close($vidStmt);
                }
            }

            header("Location: ../Vista/blogactividad.php?id=" . urlencode($id_actividad));
            exit();
        } else {
            mysqli_stmt_close($stmt);
            $message = 'Error al registrar la actividad en la base de datos.';
        }
    } else {
        $message = 'Error en la preparacion de la consulta.';
    }
} else {
    $message = 'Complete todos los campos requeridos para registrar la actividad.';
}

header("Location: ../Vista/Actividades.php?message=" . urlencode($message));
exit();
?>