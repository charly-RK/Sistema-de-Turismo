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
    $rango = isset($usuario['rango']) ? $usuario['rango'] : '';
  }
}

$_SESSION['rango'] = $rango;

?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Añadir Productos</title>


  <link
    href="https://cdn.jsdelivr.net/npm/remixicon@4.0.0/fonts/remixicon.css"
    rel="stylesheet" />
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css">

</head>

<body>

  <header>
    <input type="checkbox" name="" id="chk1">
    <div class="logo">
      <img src="../imagenes/logo.png" alt="logo" />
    </div>


    <ul class="nav__links">
      <li><a href="../Controlador/Controlador.php?campo=1">Inicio</a></li>
      <li><a href="../Controlador/Controlador.php?campo=2">Reservaciones</a></li>
      <li><a href="#">Restaurante</a></li>
      <li><a href="#">Blog</a></li>
      <li><a href="#">Contactanos</a></li>
      <li class="dropdown">
        <a href="#" class="dropbtn">Herramientas</a>
        <div class="dropdown-content">
          <a href="../Controlador/Controlador.php?campo=5">Boletos</a>
          <a href="../Controlador/Controlador.php?campo=6">Productos</a>
          <a href="#">Enlace 3</a>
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
    <div class="login">
      <span><i class="ri-user-3-fill"></i></span>

    </div>
  </header>

  <section>
    <main>
      <h1 class="tit">REGISTRO DE PRODUCTOS</h1>
      <hr class="l1">

      <!-- Agregar formulario para nuevo producto -->
      <div class="product-container">
        <form action="../Model/ingresoProd.php" method="post" class="Formulario" enctype="multipart/form-data">
          <h3>Nuevo Producto</h3>
          <div class="form-group">
            <label for="product-name">Nombre del producto</label>
            <input type="text" id="product-name" name="nombre" pattern="[A-Za-z ]+" title="Solo se permiten letras." required>
          </div>

          <div class="form-group">
            <label for="product-photo">Imagen del Producto</label>
            <input type="file" id="product-photo" name="imagen" accept="image/*" required>
          </div>

          <div class="form-group">
            <label for="product-description">Descripción</label>
            <textarea id="product-description" name="descripcion" required></textarea>
          </div>

          <div class="form-group">
            <label for="product-price">Precio</label>
            <input type="number" id="product-price" name="precio" min="1" max="100" step="0.01" required>
          </div>

          <div class="form-group">
            <label for="product-stock">Stock Disponible</label>
            <input type="number" id="product-stock" name="stock_disponible" min="1" max="100" required>
          </div>

          <div class="form-group">
            <label for="product-category">Categoría</label>
            <select id="product-category" name="categoria" required>
              <option value="" disabled selected>Selecciona una categoría</option>
              <option value="Desayuno">Desayunos</option>
              <option value="Almuerzo">Almuerzos</option>
              <option value="Mierienda">Meriendas</option>
              <option value="Otros">Otros</option>

            </select>
          </div>

          <?php
          // Mostrar el mensaje si existe
          if (isset($_GET['message'])) {
            echo '<p class="mensaje">' . $_GET['message'] . '</p>';
          }
          ?>

          <button type="submit" class="add-to-cart-button">Agregar al catálogo</button>
        </form>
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
  </script>

  <style>
    .tit {
      margin-top: -30px;
      color: #333;
      text-align: center;
      margin-bottom: 10px;
    }

    .l1 {
      border: 1px solid #333;
      width: 40%;
      text-align: center;
      margin: 0 auto;
      margin-bottom: 25px;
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


    .container {
      min-height: 100vh;
      margin: auto;
      padding: 4rem;
      display: flex;
      flex-direction: column;
      font-family: "Montserrat", sans-serif;
      background: linear-gradient(to right,
          rgba(2, 82, 89, 0.9),
          rgba(255, 255, 255, 0)),
        url("../imagenes/backgr.jpg");
      background-position: center center;
      background-size: cover;
      background-repeat: no-repeat;
      background-attachment: fixed;
      margin-bottom: 5%;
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
      padding: 10%;
      margin-left: 100px;
      animation: slideIn 1s ease-out;
    }

    .main-shifted {
      margin-left: 300px;
      transition: margin-left 0.5s;
      padding: 50px;
    }

    /*ANIMACION DE CARGA*/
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




    /*----------------*/
    /*  PRODUCTOS     */
    /*----------------*/

    .catalog-container {
      margin: 50px auto;
      max-width: 800px;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
    }

    .catalog-title {
      width: 100%;
      font-size: 1.5em;
      font-weight: bold;
      padding-bottom: 20px;
      text-align: center;
      margin: 0 auto;
    }

    .sidebar.active+section .catalog-title {
      margin: 0 auto;
    }

    /*/////////////////////////////*/
    /* Estilos para el formulario de ingreso de 
    detalles del nuevo producto */
    /*/////////////////////////////*/

    /* Estilos para el formulario de ingreso */
    .product-container {
      align-items: center;
      border: 1px solid #487b3c;
      border-radius: 20px;
      padding: 50px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      background-color: #c3d6d7;
      width: 600px;
      margin: 0 auto;
      height: 700px;
    }

    /* Ajustamos el margen cuando el menú lateral está abierto */
    .sidebar.active+section .product-container {
      margin: 0 450px;
    }

    .product-container h3 {
      font-size: 1.3em;
      font-weight: bold;
      margin-bottom: 25px;
      text-align: center;
    }

    .product-container .form-group {
      margin-bottom: 27px;
    }

    .product-container label {
      margin-bottom: 30px;
      font-size: 1em;
      font-weight: bold;
    }

    .product-container input[type="text"],
    .product-container input[type="number"],
    .product-container select,
    .product-container textarea {
      width: 100%;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 1em;
      outline: none;
    }

    .product-container textarea {
      resize: vertical;
    }

    .product-container select {
      appearance: none;
      background: transparent;
      padding-right: 25px;
      background-image: linear-gradient(45deg, transparent 50%, #ccc 50%),
        linear-gradient(135deg, #ccc 50%, transparent 50%);
      background-position: calc(100% - 10px) center, calc(100% - 15px) center;
      background-size: 5px 5px, 5px 5px;
      background-repeat: no-repeat;
    }

    .product-container button {
      background-color: #00605f;
      color: #fff;
      padding: 8px 20px;
      border: none;
      border-radius: 20px;
      font-size: 1.1em;
      cursor: pointer;
      transition: background-color 0.2s;
    }

    .product-container button:hover {
      background-color: #0e7b7a;
    }

    .product-container input[type="text"],
    .product-container input[type="number"],
    .product-container select,
    .product-container textarea {
      width: 100%;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 11px;
      font-size: 1em;
      outline: none;
    }
  </style>

</body>

</html>