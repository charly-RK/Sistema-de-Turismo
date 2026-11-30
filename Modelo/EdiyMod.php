<?php
require_once __DIR__ . '/../Config/Sesion.php';
$conn = obtenerConexion();
$nombreServicio = trim($_POST['nombreP'] ?? '');

include("../Vista/Edid_Mod.php");
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

</head>

<body>




    <section>
        <main>
            <h2 class="servicios">Resultado de la búsqueda</h2>
            <div class="catalog">
                <?php
                $buscarParam = '%' . $nombreServicio . '%';
                $stmt = mysqli_prepare($conn, "SELECT * FROM servicios WHERE nombre LIKE ? OR tipoS LIKE ?");
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "ss", $buscarParam, $buscarParam);
                    mysqli_stmt_execute($stmt);
                    $resultado = mysqli_stmt_get_result($stmt);
                } else {
                    $resultado = false;
                }

                $prevTipo = null; // Variable para almacenar el tipo de servicio anterior
                while ($resultado && $servicio = mysqli_fetch_array($resultado)) {
                    $tipoServicio = $servicio['tipoS'];
                    $nombreServicioItem = $servicio['nombre'];
                    $descripcionServicio = $servicio['descripcion'];
                    $precioServicio = $servicio['precio'];
                    $stockServicio = $servicio['stock_disponible'];

                    if ($tipoServicio !== $prevTipo) {
                        // Si es un nuevo tipo de servicio, muestra el título de la categoría
                        if ($prevTipo !== null) {
                            echo "</div>"; // Cierre del contenedor de la categoría anterior
                        }
                        echo "<div class='category-row'>"; // Apertura de un nuevo contenedor para la fila de productos
                        echo "<div class='category-container'>";
                        echo "<h2 class='title'>" . htmlspecialchars($tipoServicio, ENT_QUOTES, 'UTF-8') . "</h2>";
                        echo "<hr>";
                        echo "</div>";
                        $prevTipo = $tipoServicio;
                    }
                ?>
                    <div class="product-container">
                        <div class="container">
                            <div class="icons-container">
                                <?php echo "<a href='../Modelo/Eliminar.php?id=" . (int)$servicio['id_servicio'] . "'><span class='material-symbols-outlined delete-icon'>delete</span></a>"; ?>
                                <a class="ewk_banner_link" href="../Vista/Modificar.php?id=<?php echo (int)$servicio['id_servicio']; ?>"><span class='material-symbols-outlined registration-icon'>app_registration</span></a>
                            </div>
                            <img src="../Img/<?php echo $servicio['imagen']; ?>" alt="<?php echo $nombreServicio; ?>" class="product-image">
                            <div class="product-details">
                                <div class="product-name"><?php echo $nombreServicio; ?></div>
                                <div class="product-description"><?php echo $descripcionServicio; ?></div>
                                <div class="product-price">Precio: $<?php echo $precioServicio; ?></div>
                                <div class="product-stock">Stock Disponible: <?php echo $stockServicio; ?></div>
                                <div class="product-type">Tipo de Servicio: <?php echo $tipoServicio; ?></div>
                            </div>
                        </div>
                    </div>
                <?php
                }
                echo "</div>"; // Cierre del último contenedor de la fila de productos
                ?>
            </div>
        </main>
    </section>





    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>





    </script>

    <style>
        .material-symbols-outlined {
            color: #333;
            padding: 5px;

        }

        .delete-icon {



            margin-left: 10px;
        }

        .registration-icon {



            margin-left: 140px;
        }

        .bottom {

            position: relative;
            bottom: -10%;
            width: 100%;
            transition: 0.5s;
        }

        .bottom .imgBox {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-top: auto 0;
            position: absolute;
            left: 5px;
        }

        .bottom .imgBox img {
            width: 100%;
            height: 100%;
            object-fit: cover;

        }

        .bottom .text {
            position: relative;
            height: 70px;
            top: 15px;
            align-items: center;
            font-size: 1em;
            color: #fff;
            padding-left: 80px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: 0.5s;
            white-space: nowrap;
        }

        .bottom .text1 {
            position: relative;
            height: 70px;
            top: 25px;
            align-items: center;
            font-size: 1em;
            color: #fff;
            padding-left: 10px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: 0.5s;
            white-space: nowrap;
        }


        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --clr: #fff;
        }

        body {

            background: var(--clr);
        }




        /*----------------*/
        /*  PRODUCTOS     */
        /*----------------*/

        /* Estilos para el título de la categoría */


        .title {
            font-size: 1.5em;
            font-weight: bold;
            color: #48216c;
            text-transform: uppercase;
            margin-bottom: 10px;
            animation: slideIn 1s ease-out;
        }

        hr {
            border: 1px solid #ccc;
            margin-bottom: 20px;
        }

        /* Estilos para el contenedor principal de productos y categorías */
        .catalog {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-start;
        }

        /* Estilos para cada contenedor de categoría */
        .category-container {
            width: 100%;
            margin-bottom: 10px;
        }

        /* Estilos para cada contenedor de producto */
        .container {
            width: 250px;
            margin: 10px;
            border: 1px solid #ccc;
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 30px;
            animation: slideIn 1s ease-out;
        }

        .product-container {
            width: 48%;
            margin-bottom: 20px;
        }

        .category-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .product-image {
            width: 70%;
            height: 70%;
            border-radius: 10px;
            object-fit: cover;
            margin: 0 auto;
            display: block;
            margin-bottom: 10px;
        }

        .product-details {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .product-name {
            font-size: 1.2em;
            font-weight: bold;
            margin-bottom: 5px;
        }


        .product-description {
            font-size: 1.1em;
            margin: 0 auto;
            margin-bottom: 7px;
            text-align: justify;
            max-width: 100%;
            overflow-wrap: break-word;
        }

        .product-price {
            font-size: 1.1em;

            font-weight: bold;
            margin-bottom: 5px;
        }

        .product-stock {
            margin-bottom: 5px;
            font-weight: bold;
        }

        .product-type {


            font-weight: bold;

        }



        /* Animación "slideIn" */
        @keyframes slideIn {
            0% {
                opacity: 0;
                transform: translateY(-20px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>


</body>

</html>