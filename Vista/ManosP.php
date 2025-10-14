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



?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>La Mano de la Pachamama</title>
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
      <h2 class="Actividad">La Mano de la Pachamama</h2>
      <div class="Informacion">

        <p>La Mano de la Pachamama, un asombroso mirador en Ecuador que se asemeja a una mano emergente de la naturaleza, ha sido erigido en la ciudad de Baños de Agua Santa, tomando inspiración de otros monumentos de renombre mundial, cuentos como el Puente Dorado en Vietnam. la Mano del Gigante Huila en Colombia y hasta la Mano de Dios en Baños de Agua Santa.</p>

        <h2>Inauguración</h2>
        <p>La Mano de la Pachamama en Ecuador fue oficialmente inaugurada coincidiendo con la llegada del verano andino el 24 de junio de 2021. El acceso al sitio está cuidadosamente controlado, y para preservar la hermosa obra de arte pintada en el suelo, se requiere ingresar descalzo o utilizando protecciones en los zapatos.</p>

        <h2>Construida por</h2>
        <p>El monumento representa una búsqueda de reconexión con la naturaleza y un continuo proceso de aprendizaje. Fue erigido bajo la dirección del artista Ricardo Alexis Guerra, junto a Felipe Arriega y Lenyn Guerra todos ellos artistas locales de Baños de Agua Santa.</p>

        <h2>Imágenes</h2>
        <div class="image-gallery">
          <img src="../imagenes/Gall1.jpg" alt="Imagen 1">
          <img src="../imagenes/Gall2.jpg" alt="Imagen 2">
          <img src="../imagenes/Gall3.jpg" alt="Imagen 3">
          <img src="../imagenes/Gall4.jpg" alt="Imagen 4">
          <!-- Agrega más imágenes según sea necesario -->
        </div>
        <br>
        <h2>Precios</h2>
        <p>Adultos $7<br>

          Niños 6 - 12 años y tercera edad $3 </p>

        <h2>Horarios</h2>
        <div class="list">
          <ul>
            <li><span class="highlight">Domingo a Jueves:</span> 8:30 am a 8 pm.</li>
            <li><span class="highlight">Viernes y Sábado:</span> 8:30 am a 9 pm.</li>
          </ul>
        </div>
        <br>
        <h2>Dirección</h2>
        <p>La Mano de la Pachamama se encuentra al borde de una de las quebradas que descienden del volcán Tungurahua, se construyó con gran detalle y decorado con temas que asemejan un bosque o la naturaleza biodiversa que rodea a Runtun y la Ciudad de Baños de Agua Santa<br>
          Vía a Runtun Km 7,5<br>
          Baños - Ecuador<br>
          A 7 min. del Café del Cielo y el Hotel Luna Volcán, Adventure SPA</p>

        <h2>Ubicación</h2>
        <p>Puedes encontrar la ubicación en el siguiente: <a class="map-link" href="https://www.google.com/search?sca_esv=cd001f959442fb9e&sxsrf=ACQVn09CfiuBkuf1SB_
3bYUJgHWVWDZ2A:1706478812126&q=la+mano+de+la+pachamama+ubicacion&npsic=
0&rflfq=1&rldoc=1&rllag=-1403222,-
78420613,1348&tbm=lcl&sa=X&ved=2ahUKEwjdhqf7iIGEAxV7soQIHUxnC_EQtgN6BAgVEAE&b
iw=1366&bih=679&dpr=1#rlfi=hd:;si:;mv:[[-1.3915878,-78.4136006],[-1.4148581,-
78.4276272]];tbs:lrf:!1m4!1u2!2m2!2m1!1e1!2m1!1e2!3sIAE,lf:1,lf_ui:2" target="_blank">Cómo llegar</a>.</p>

        <h2>NORMAS para el acceso</h2>
        <div class="list">
          <ul>
            <li>Prohibido el ingreso de mascotas</li>
            <li>No se permite el acceso con alimentos y bebidas</li>
            <li>El ingreso a las Manos de la Pachamama será descalzo en días soleados y en días de lluvia se les colocará unos cubre zapatos</li>
          </ul>
        </div>

        <br>
        <h2>Videos: </h2>
        <!-- Video al final del contenido -->
        <div class="video-gallery">

          <iframe width="560" height="315" src="../Videos/video1.mp4" title="YouTube video" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
          <!-- Agrega más videos según sea necesario -->
        </div>


      </div>

    </main>
  </section>


  <footer class="footer">
    <div class="section__container footer__container">
      <h2 class="section__header"> ¡Tu viaje comienza con nosotros!</h2>
      <div class="footer__socials">
        <a href="#"><i class="ri-facebook-fill"></i></a>
        <a href="#"><i class="ri-twitter-fill"></i></a>
        <a href="#"><i class="ri-instagram-fill"></i></a>
      </div>
      <ul class="footer__links">
        <!--
          <li><a href="#home">inicio</a></li>
        -->


      </ul>
    </div>
    <div class="footer__bar">
      Copyright © 2024. Todos los derechos reservados.
    </div>
  </footer>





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
    /* Estilos para la galería de imágenes */
    .image-gallery {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
    }

    .image-gallery img {
      width: 300px;
      height: auto;
      margin: 10px;
    }

    /* Estilos para la galería de videos */
    .video-gallery {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
    }

    .video-gallery iframe {
      width: 560px;
      height: 315px;
      margin: 10px;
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


    .Actividad {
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


    .Informacion p {
      margin-bottom: 60px;
      display: flex;
      flex-wrap: wrap;
      justify-content: flex-start;


    }

    .Informacion::after {
      content: "";
      display: table;
      clear: both;
    }

    .Informacion {
      margin: 0 auto;
      width: 60%;
      justify-content: flex-start;
      background-color: #f9f9f9;
      padding: 35px;
      border-radius: 15px;
      margin-bottom: 5%;


    }

    .Actividad2 {
      font-size: 19px;
      margin-bottom: 20px;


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

    .Actividad {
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



    /*////////////FOOTER///////////*/
    .footer__container {
      text-align: center;
    }

    .footer__socials {
      margin-block: 2rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 1rem;
      flex-wrap: wrap;
    }

    .footer__socials a {
      padding: 2px 8px;
      font-size: 1.5rem;
      color: var(--white);
      background-color: var(--text-dark);
      border-radius: 100%;
      transition: 0.3s;
    }

    .footer__socials a:hover {
      background-color: var(--primary-color);
    }

    .footer__links {
      list-style: none;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 2rem;
      flex-wrap: wrap;
    }

    .footer__links a {
      font-size: 1.1rem;
      font-weight: 500;
      color: var(--text-dark);
      transition: 0.3s;
    }

    .footer__links a:hover {
      color: var(--primary-color);
    }

    .footer__bar {
      padding: 1rem;
      font-size: 0.9rem;
      color: var(--text-dark);
      text-align: center;
      border-top: 1px solid gray;
    }
  </style>

</body>

</html>