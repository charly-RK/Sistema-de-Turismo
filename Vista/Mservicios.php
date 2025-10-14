<?php
session_start(); // Inicia la sesión

include("../config/LoginBD.php");

$rango = '';

if (isset($_SESSION['usuario'])) {
  $usuario = $_SESSION['usuario'];
  $sql = "SELECT * FROM usuarios WHERE usuario = '$usuario'";
  $resultado = mysqli_query($conn, $sql);

  if ($resultado && mysqli_num_rows($resultado) > 0) {
    $usuario = mysqli_fetch_assoc($resultado);
    $rango = isset($usuario['rango']) ? $usuario['rango'] : '';
  }
}

$_SESSION['rango'] = $rango;

$resultado2 = null;


if (isset($_POST['nombreP'])) {
  $nombreP = $_POST['nombreP'];

  // Consulta preparada para evitar SQL injection
  $sql = "SELECT * FROM servicios WHERE nombre LIKE ? OR tipoS LIKE ?";

  $stmt = mysqli_prepare($conn, $sql);
  // Agregar el % al principio y al final del valor de búsqueda para buscar coincidencias parciales
  $nombreP = '%' . $nombreP . '%';
  mysqli_stmt_bind_param($stmt, "ss", $nombreP, $nombreP);
  mysqli_stmt_execute($stmt);
  $resultado2 = mysqli_stmt_get_result($stmt);
}

$prevTipo = null;
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Servicios</title>
</head>

<link
  href="https://cdn.jsdelivr.net/npm/remixicon@4.0.0/fonts/remixicon.css"
  rel="stylesheet" />
<link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<body>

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
      <li><a href="../Controlador/Controlador.php?campo=10">Detalle Compra</a></li>

      <!-- Condicionar la visibilidad del botón "AÑADIR PRODUCTO" según el rango -->
      <?php if ($rango === "administrador" || $rango === "Administrador") { ?>
        <li class="dropdown">
          <a href="#" class="dropbtn">Herramientas</a>
          <div class="dropdown-content">
            <a href="../Controlador/Controlador.php?campo=5">Registro de Servicios</a>
            <a href="../Controlador/Controlador.php?campo=6">Editar y eliminar</a>
            <a href="../Controlador/Controlador.php?campo=7">Añadir Actividades</a>
            <a href="../Controlador/Controlador.php?campo=8">Reportes</a>
          </div>
        <li>

        <?php } ?>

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

  <section>
    <main>
      <h2 class="servicio">Servicios</h2>
      <form action="" method="post">
        <label for="searchInput">Buscar:</label>
        <input type="text" id="searchInput" name="nombreP" placeholder="Escribe tu búsqueda aquí" required>
        <button type="submit">Buscar</button>
      </form>


      <div class="catalog2">
        <h2 class="servicio2">Resultado de la búsqueda</h2>
        <?php
        if ($resultado2) {
          $prevTipo = null;
          while ($servicio = mysqli_fetch_array($resultado2)) {
            $stock_disponible = $servicio['stock_disponible'];
            $descripcion = $servicio['descripcion'];
            $tipo_actual = $servicio['tipoS'];

            if ($tipo_actual !== $prevTipo) {
              // Mostrar el tipo solo cuando cambia
              $prevTipo = $tipo_actual;
        ?>
              <div class="category-container">
                <h2 class="title"><?php echo $tipo_actual; ?></h2>
                <hr>
              </div>
            <?php
            }
            ?>
            <div class="product-container">
              <div class="container">
                <img src="../Img/<?php echo $servicio['imagen']; ?>" alt="<?php echo $servicio['nombre']; ?>" class="product-image">

                <div class="product-details">
                  <div class="product-name"><?php echo $servicio['nombre']; ?></div>
                  <div class="product-description"><?php echo $descripcion; ?></div>
                  <div class="product-price">$<?php echo $servicio['precio']; ?></div>
                  <div class="product-stock">Stock Disponible: <?php echo $stock_disponible; ?></div>
                  <div class="quantity-selector">
                    <label class="quantity-label">Cantidad:</label>
                    <input class="quantity-input" type="number" min="1" max="<?php echo $stock_disponible; ?>" value="1">
                    <button class="increment-button" onclick="incrementQuantity(this)">+</button>
                  </div>
                  <button class="add-to-cart-button" onclick="addToCart('<?php echo $servicio['nombre']; ?>', <?php echo $servicio['precio']; ?>, <?php echo $stock_disponible; ?>)">Añadir al carrito</button>
                </div>
              </div>
            </div>
        <?php
          }
        } else {
          // Mostrar mensaje si no hay resultados de búsqueda
          echo "<p> : No se encontraron resultados para la búsqueda.</p>";
        }
        ?>

      </div>



      <div class="catalog">
        <?php
        include("../Model/servicios.php");
        ?>
      </div>

    </main>
  </section>


  <script>
    function showOptions() {
      var optionsContainer = document.getElementById("optionsContainer");
      optionsContainer.style.display = "block";
    }

    function hideOptions() {
      var optionsContainer = document.getElementById("optionsContainer");
      var login = document.querySelector(".login");

      // Verifica si el mouse está fuera del contenedor de inicio de sesión y del menú de opciones
      if (!login.contains(event.relatedTarget) && !optionsContainer.contains(event.relatedTarget)) {
        optionsContainer.style.display = "none";
      }
    }
  </script>

  <style>
    .login {
      padding: 0.5rem 1rem;
      display: flex;
      align-items: center;
      gap: 1rem;
      font-weight: 600;
      color: var(--white);
      background-color: var(--primary-color);
      border-radius: 2rem;
      cursor: pointer;
      transition: 0.3s;
      margin-right: 30px;
      position: relative;
    }

    .login:hover {
      background-color: #0e7b7a;
    }

    .login span {
      padding: 5px 8px;
      font-size: 1.5rem;
      color: var(--primary-color);
      background-color: var(--white);
      border-radius: 100%;
    }

    .login i {
      color: var(--primary-color);
    }

    /* Estilos para el menú de opciones */
    .options {
      display: none;
      position: absolute;
      top: 95%;
      left: -35px;
      background-color: #00605f;

      padding: 5px 0;
      width: 150px;
      z-index: 1;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      border-radius: 20px;
    }

    .options a {
      display: block;
      text-decoration: none;
      color: #ccc;
      padding: 10px;
      transition: background-color 0.3s;
      border-radius: 20px;
    }

    .options a:hover {
      background-color: #f0f0f0;
      color: #000
    }



    /*CARRITO */
    .cart-icon {
      position: relative;
      margin-right: 20px;
    }

    .cart-icon a {
      color: #000;
      font-size: 1.5em;
    }

    .cart-icon i {
      cursor: pointer;
      color: #000;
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

    @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap");

    :root {
      --primary-color: #00605f;
      --primary-color-dark: #017479;
      --text-dark: #100629;
      --white: #ffffff;
      --max-width: 1200px;
      --border-radius: 2rem;
    }

    * {
      padding: 0;
      margin: 0;
      box-sizing: border-box;
    }


    /* Estilo para el menú desplegable */
    .dropdown {
      display: inline-block;
      position: relative;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      top: 120%;
      left: 0;
      width: 200px;
      background: linear-gradient(to right,
          rgba(2, 82, 89, 0.9),
          rgba(255, 255, 255, 0)),
        url("../imagenes/backgr.jpg");
      background-position: center center;
      background-size: cover;
      background-repeat: no-repeat;
      background-attachment: fixed;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
      z-index: 1;
      border-radius: 20px;
      font-weight: 700;
    }

    .dropdown-content a {
      color: #383939;
      padding: 12px 16px;
      text-decoration: none;
      font-family: "Montserrat", sans-serif;
      display: block;
      font-size: 14px;
      border-radius: 20px;

    }

    .dropdown-content a:hover {
      background-color: #ffffff7c;
      border: none;
      top: 3%;
    }

    /* Mostrar el menú desplegable al pasar el ratón sobre el enlace */
    .dropdown:hover .dropdown-content {
      display: block;
    }


    .servicio {
      width: 100%;
      font-size: 2.5em;
      font-weight: bold;
      margin-bottom: 20px;
      text-align: center;
      margin-top: 5%;
    }


    header {
      width: 100%;
      height: 80px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: fixed;
      z-index: 99;
      box-shadow: 0 0 5px #2b2a2a;

      padding: 0.5rem 1rem;
      /*gap: 1rem;*/
      background: linear-gradient(to right,
          rgba(2, 82, 89, 0.9),
          rgba(255, 255, 255, 0)),
        url("../imagenes/backgr.jpg");
      background-position: center center;
      background-size: cover;
      background-repeat: no-repeat;
      background-attachment: fixed;
    }

    #chk1 {
      display: none;


    }

    i {
      color: #fff;
      cursor: pointer;
    }

    header .logo {

      max-width: 70px;
      margin-left: 50px;
    }

    header .logo img {
      width: 100%;
      height: auto;
    }

    header .search-box {
      flex: 1;
      position: relative;
    }

    .search {
      width: 100%;
      max-width: 300px;
      padding: 0.5rem 1rem;
      display: flex;
      align-items: center;
      gap: 1rem;
      background-color: var(--white);
      border-radius: 2rem;
      transition: 0.3s;

      margin-right: 20px;
    }

    .search input {
      width: 100%;
      font-size: 1rem;
      color: var(--primary-color);
      outline: none;
      border: none;

    }

    .search input::placeholder {
      color: var(--secondary-color);
    }

    .search span {
      font-size: 1.5rem;
      color: var(--primary-color);
    }

    .search i {
      color: var(--primary-color);
    }

    header ul {
      flex: 2;
      display: flex;
      justify-content: space-evenly;
    }

    header ul li {
      list-style: none;
    }

    header ul li a {
      text-decoration: none;
      color: #fff;
      font-weight: 600;
      text-transform: uppercase;
      padding: 10px 15px;
    }

    header ul li a:hover {
      border-bottom: 2px solid cadetblue;
    }

    header .menu {
      font-size: 2.5em;
      display: none;
    }

    @media(max-width:1000px) {
      .search-box button {
        position: absolute;
      }

      header ul {
        position: fixed;
        top: 100px;
        right: -100%;
        background: rgba(0, 0, 0, 0.5);
        height: calc(100vh - 100px);
        width: 50%;
        flex-direction: column;
        align-items: center;
        transition: right 0.5s linear;
      }

      header .menu {
        display: block;
        width: 100px;
        text-align: center;
        color: #000;
      }

      #chk1:checked~ul {
        right: 0;

      }



    }

    .nav__links {
      list-style: none;
      display: flex;
      align-items: center;
      gap: 0rem;
      margin-left: 20%;
      font-family: 'Open Sans', sans-serif;
    }




    .login {
      padding: 0.5rem 1rem;
      display: flex;
      align-items: center;
      gap: 1rem;
      font-weight: 600;
      color: var(--white);
      background-color: var(--primary-color);
      border-radius: 2rem;
      cursor: pointer;
      transition: 0.3s;
      margin-right: 30px;
    }

    .login:hover {
      background-color: #0e7b7a;
    }

    .login span {
      padding: 5px 8px;
      font-size: 1.5rem;
      color: var(--primary-color);
      background-color: var(--white);
      border-radius: 100%;
    }

    .login i {
      color: var(--primary-color);
    }

    .menu i {
      color: var(--primary-color);
    }



    @media (width < 1200px) {
      .search {
        max-width: 235px;
      }

      .destination__container {
        grid-template-columns: 1fr;
      }

    }

    @media (width < 900px) {
      .nav__links {
        display: none;
      }

      .content h1 {
        font-size: 4rem;
      }

      .destination__grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .BEntradas {
        padding-top: 35%;
      }


    }

    @media (width < 600px) {
      .search {
        display: none;
      }

      .destination__container {
        padding-left: 3rem;
      }

      .content h1 {
        font-size: 3rem;
      }

      .destination__grid {
        grid-template-columns: repeat(1, 1fr);
      }



    }


    .catalog2 p {
      margin-bottom: 60px;
      display: flex;
      flex-wrap: wrap;
      justify-content: flex-start;


    }

    .catalog2::after {
      content: "";
      display: table;
      clear: both;
    }

    .catalog2 {
      display: flex;
      flex-wrap: wrap;
      justify-content: flex-start;
      background-color: #f9f9f9;
      padding: 15px;
      border-radius: 15px;
      margin-bottom: 5%;


    }

    .servicio2 {
      font-size: 19px;
      margin-bottom: 20px;


    }

    form {
      display: flex;
      align-items: center;
      max-width: 400px;
      margin: 0;
      border: 2px solid #ccc;
      border-radius: 25px;
      padding: 10px;
      background-color: #f9f9f9;
      margin-bottom: 40px;
    }

    label {
      font-size: 1.2em;
      font-weight: bold;
      margin-right: 10px;
      color: #333;
    }

    input[type="text"] {
      flex: 1;
      padding: 8px;
      border: none;
      border-radius: 20px;
      outline: none;
    }

    input[type="text"]::placeholder {
      color: #aaa;
    }

    button {
      padding: 8px 20px;
      border: none;
      border-radius: 20px;
      background-color: #00605f;
      color: #fff;
      font-size: 1.1em;
      cursor: pointer;
    }

    button:hover {
      background-color: #0a7d7c;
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
      /*width: 100%;  */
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
    /*  PRODUCTOS     */
    /*----------------*/

    /* Estilos para el título de la categoría */

    .servicios {
      margin-top: 5%;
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
      width: 300px;
      margin: 10px;
      border: 1px solid #ccc;
      border-radius: 10px;
      padding: 2rem;
      margin-bottom: 30px;
      animation: slideIn 1s ease-out;
      display: inline-block;
      flex-direction: column;
      font-family: "Montserrat", sans-serif;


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

    .product-des {
      font-size: 1.1em;

      margin-bottom: 7px;
      text-align: justify;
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
      color: #666;
      margin-bottom: 5px;
    }

    .product-stock {
      margin-bottom: 5px;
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