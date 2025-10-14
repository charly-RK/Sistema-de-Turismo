<?php
include("../Config/LoginBD.php");
$nombreP = $_POST['nombreP'];

include("../Vista/Editar_modificar.php");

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
            <h2 class="medicinas">Resultado de la busqueda</h2>
            <div class="catalog">

                <?php
                $sql = "SELECT * FROM productos where nombre_producto = '$nombreP';"; // Ordenar los productos por categoría
                $resultado = mysqli_query($conn, $sql);

                $prevCategoria = null;

                while ($producto = mysqli_fetch_array($resultado)) {
                    $stock_disponible = $producto['stock_disponible'];
                    $descripcion = $producto['descripcion'];
                    $categoria_actual = $producto['categoria'];

                    if ($categoria_actual !== $prevCategoria) {
                        // Mostrar la categoría solo cuando cambia
                        $prevCategoria = $categoria_actual;
                ?>
                        <div class="category-container">
                            <h2 class="title"><?php echo $categoria_actual; ?></h2>
                            <hr>
                        </div>
                    <?php
                    }
                    ?> <div class="product-container">
                        <div class="container">

                            <div class="icons-container">
                                <?php echo "<a href='../Model/EliminarPro.php?nombrePr=" . $producto['nombre_producto'] . "'><span class='material-symbols-outlined delete-icon'>delete</span></a>"; ?>
                                <a class="ewk_banner_link" href="../Vista/ModificarPro.php?id=<?php echo $producto['id_producto']; ?>"><span class='material-symbols-outlined registration-icon'>app_registration</span></a>
                            </div>


                            <img class="product-image" src="../imagen/<?php echo $producto['imagen']; ?>" alt="<?php echo $producto['nombre_producto']; ?>">
                            <div class="product-details">
                                <div class="product-name"><?php echo $producto['nombre_producto']; ?></div>
                                <div class="product-price">$<?php echo $producto['precio']; ?></div>
                                <div class="product-stock">Stock Disponible: <?php echo $stock_disponible; ?></div>
                                <div class="product-desc">Descripcion: <?php echo $descripcion; ?></div>

                            </div>
                        </div>
                    </div>
                <?php
                }

                // Cerrar el contenedor de la última categoría
                ?>

            </div>




            </div>
        </main>
    </section>






    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <script>
        let menuLateral = document.querySelector('.menuLateral');
        let sidebar = document.querySelector('.sidebar');
        let mainContent = document.querySelector('main');
        menuLateral.onclick = function() {
            menuLateral.classList.toggle('active');
            sidebar.classList.toggle('active');
            mainContent.classList.toggle('main-shifted');
        }

        let menuItems = document.querySelectorAll('.Menulist li');

        function activateIcon() {
            menuItems.forEach(item => item.classList.remove('active'));
            this.classList.add('active');
        }

        // Función para redirigir a la URL especificada en el atributo href
        function redirectToLink(event) {
            event.preventDefault();
            const link = this.getAttribute('href');
            if (link) {
                window.location.href = link;
            }
        }

        menuItems.forEach(item => {
            item.addEventListener('mouseover', activateIcon);
            item.querySelector('a').addEventListener('click', redirectToLink);
        });

        // Resto del código JavaScript
        menuLateral.onclick = function() {
            menuLateral.classList.toggle('active');
            sidebar.classList.toggle('active');
            mainContent.classList.toggle('main-shifted');
        }


        //Funcion de Mostrar catalog (model )
        function incrementQuantity(button) {
            const quantityInput = button.previousElementSibling;
            const stockAvailable = parseInt(quantityInput.getAttribute('max'));
            const currentQuantity = parseInt(quantityInput.value);

            if (currentQuantity < stockAvailable) {
                quantityInput.value = currentQuantity + 1;
            }
        }
    </script>

    <style>
        .product-desc {
            font-size: 1em;
            color: #333;
            margin-bottom: 10px;
            max-width: 150px;
            overflow: hidden;
            text-overflow: ellipsis;
            word-wrap: break-word;
            display: -webkit-box;

            -webkit-box-orient: vertical;
            font-weight: 550;

        }

        .material-symbols-outlined {

            color: #333;
            padding: 5px;

        }

        .delete-icon {
            margin-left: 10px;
        }

        .registration-icon {

            margin-left: 100px;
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
        /*  CONTENIDO      */
        /*----------------*/
        main {
            /*width: 100%;   */
            box-sizing: border-box;
            padding: 50px;
            margin-left: 100px;
        }

        .main-shifted {
            margin-left: 300px;
            transition: margin-left 0.5s;
            padding: 50px;
        }

        /*----------------*/
        /*  MENU LATERAL  */
        /*----------------*/

        .rounded-icons {
            background: #48216c;
            border-top-left-radius: 50px;
            border-bottom-left-radius: 50px;
        }

        .rounded-icons::before {
            content: '';
            position: absolute;
            top: -20px;
            right: 0;
            width: 20px;
            height: 20px;
            border-bottom-right-radius: 20px;
            box-shadow: 5px 5px 0 5px #fff;
            background: transparent;
        }

        .rounded-icons::after {
            content: '';
            position: absolute;
            bottom: -20px;
            right: 0;
            width: 20px;
            height: 20px;
            border-top-right-radius: 20px;
            box-shadow: 5px -5px 0 5px #fff;
            background: transparent;
        }

        .sidebar ul li.active.rounded-icons::before,
        .sidebar ul li.active.rounded-icons::after,
        .sidebar ul li.rounded-icons:hover.active::before,
        .sidebar ul li.rounded-icons:hover.active::after {
            /* estilos de la animacion de las esquinas */
            background: #fff;
        }

        .sidebar ul li.active.rounded-icons::before {
            box-shadow: 5px 5px 0 5px #fff;
        }

        .sidebar ul li.active.rounded-icons::after {
            box-shadow: 5px -5px 0 5px #fff;
        }


        .sidebar {
            position: fixed;
            width: 80px;
            background: #48216c;
            ;
            transition: 0.5s;
            padding-left: 10px;
            overflow: hidden;
        }

        .sidebar.active {
            width: 300px;
        }

        .sidebar ul {
            position: relative;
            height: 100vh;
        }

        .sidebar ul li {
            position: relative;
            list-style: none;
        }

        .sidebar ul li.active {
            background: #fff;
            border-top-left-radius: 50px;
            border-bottom-left-radius: 50px;
        }

        .sidebar ul li.active::before {
            content: '';
            position: absolute;
            top: -20px;
            right: 0;
            width: 20px;
            height: 20px;
            border-bottom-right-radius: 20px;
            box-shadow: 5px 5px 0 5px #fff;
            background: transparent;
        }

        .sidebar ul li.active::after {
            content: '';
            position: absolute;
            bottom: -20px;
            right: 0;
            width: 20px;
            height: 20px;
            border-top-right-radius: 20px;
            box-shadow: 5px -5px 0 5px #fff;
            background: transparent;
        }

        .sidebar ul li.logo {
            margin-bottom: 50px;
        }

        .sidebar ul li.logo .icon {
            font-size: 2em;
            color: var(--clr);
        }

        .sidebar ul li.logo .text {
            font-size: 1.2em;
            font-weight: 500;
            color: var(--clr);
        }


        .sidebar ul li a {
            position: relative;
            display: flex;
            white-space: nowrap;
            text-decoration: none;
        }


        .sidebar ul li a .icon {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            min-width: 60px;
            padding-left: 10px;
            height: 70px;
            font-size: 1.5em;
            color: #fff;
            transition: 0.5s;
        }

        .sidebar ul li a .text {
            position: relative;
            height: 70px;
            display: flex;
            align-items: center;
            font-size: 1em;
            color: #fff;
            padding-left: 15px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: 0.5s;
        }

        .sidebar ul li.active a .icon {
            color: #fff;
        }

        .sidebar ul li.active a .text {
            font-weight: 700;
            color: #000000;
        }

        .sidebar ul li.active a .icon::before {
            content: '';
            position: absolute;
            inset: 5px;
            width: 60px;
            background: #48216c;
            border-radius: 50%;
            transition: 0.5s;
        }

        .sidebar ul li:hover.active a .icon::before {
            background: #48216c;
        }


        .sidebar ul li:hover a .icon,
        .sidebar ul li:hover a .text {

            color: #e26767;
            /* color: #dcc2fc;*/
        }

        .bottom {
            position: absolute;
            bottom: 0;
            width: 100%;
        }

        .imgBox {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            overflow: hidden;
        }


        .imgBox img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .menuLateral {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
            background: #894e99;
            z-index: 1000;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .menuLateral::before {
            content: '';
            position: absolute;
            width: 30px;
            height: 3px;
            background: #fff;
            transform: translateY(-9px);
            transition: 0.5s;
            box-shadow: 0 9px 0 #fff;
        }

        .menuLateral::after {
            content: '';
            position: absolute;
            width: 30px;
            height: 3px;
            background: #fff;
            transform: translateY(9px);
            transition: 0.5s;
        }

        .menuLateral.active::before {
            transform: translateY(0px) rotate(45deg);
            box-shadow: 0 0 0 #48216c;
        }

        .menuLateral.active::after {
            transform: translateY(0px) rotate(-45deg);
        }

        /*----------------*/
        /*  PRODUCTOS     */
        /*----------------*/

        /* Estilos para el título de la categoría */

        .medicinas {
            width: 100%;
            font-size: 2.5em;
            font-weight: bold;
            margin-bottom: 20px;
            text-align: center;
        }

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
            width: 210px;
            margin: 10px;
            border: 1px solid #ccc;
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 30px;
            animation: slideIn 1s ease-out;
        }

        .product-image {
            width: 100px;
            height: 100px;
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

        .product-price {
            font-size: 1.1em;
            color: #666;
            margin-bottom: 5px;
        }

        .product-stock {
            margin-bottom: 7px;
        }

        .quantity-selector {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            justify-content: space-between;
            gap: 10px;


        }

        .increment-button {
            border-radius: 2px;
            border: 1px solid #ccc;
            color: #48216c;
            width: 20px;
            padding: 0px;
            font-size: 1.2rem;


        }

        .quantity-label {
            margin-right: 0px;
        }

        .quantity-input {
            width: 50px;
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            text-align: center;
            outline: none;

        }

        .add-to-cart-button {
            background-color: #894e99;
            color: #fff;
            padding: 8px 20px;
            border: none;
            border-radius: 20px;
            font-size: 1.1em;
            cursor: pointer;
        }

        .add-to-cart-button:hover {
            background-color: #6c3075;
        }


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