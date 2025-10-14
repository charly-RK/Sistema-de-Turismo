<?php
session_start(); // Inicia la sesión
include("../config/LoginBD.php");

if (isset($_SESSION['usuario'])) { // Verifica si la variable $_SESSION['usuario'] está establecida
  $usuario = $_SESSION['usuario'];
  $sql = "SELECT * FROM usuarios WHERE usuario = '$usuario'";
  $resultado = mysqli_query($conn, $sql);

  if ($resultado && mysqli_num_rows($resultado) > 0) {
    $usuario = mysqli_fetch_assoc($resultado);
    // Obtener los datos del usuario
    $rango = isset($usuario['rango']) ? $usuario['rango'] : '';

    // Puedes agregar más campos del usuario según sea necesario
  }
?>


<?php

}
// Incluir la función para obtener el rango del usuario
$_SESSION['rango'] = $rango;
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Añadir Entradas</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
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

  <section class="BEntradas">
    <div class="EjerL">
      <h1 class="tit">REGISTRO DE SERVICIOS</h1>
      <hr class="l1">
      <p class="descr">Bienvenido al sistema de registro de servicios. Esta herramienta le permite gestionar eficientemente la información de los servicios disponibles.</p>

      <form id="serviceForm" action="../Model/ingreso.php" method="post" enctype="multipart/form-data">
        <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#serviceModal">Registrar Servicio</button>

        <!-- Modal -->
        <div class="modal fade" id="serviceModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Registrar Servicio</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div class="mb-3">
                  <label for="serviceName" class="etiqueta">Nombre del Servicio</label>
                  <input type="text" name="nombreServicio" id="serviceName" class="form-control" placeholder="Ingrese el nombre del servicio" required>
                </div>
                <div class="mb-3">
                  <label for="serviceImage" class="etiqueta">Imagen del Servicio</label>
                  <input type="file" name="imagenServicio" id="serviceImage" class="form-control" accept="image/*" required>
                </div>
                <div class="mb-3">
                  <label for="serviceDescription" class="etiqueta">Descripción del Servicio</label>
                  <textarea name="descripcionServicio" id="serviceDescription" class="form-control" placeholder="Ingrese la descripción del servicio" required></textarea>
                </div>
                <div class="mb-3">
                  <label for="servicePrice" class="etiqueta">Precio del Servicio</label>
                  <input type="number" name="precioServicio" id="servicePrice" class="form-control" placeholder="Ingrese el precio del servicio" step="0.01" required>

                </div>
                <div id="priceError" style="color: #4f9d37; margin-bottom: 10px; font-weight: bold;"></div>

                <div class="mb-3">
                  <label for="serviceStock" class="etiqueta">Stock Disponible</label>
                  <input type="number" name="stockServicio" id="serviceStock" class="form-control" placeholder="Ingrese el stock disponible" min="0" required>

                </div>

                <div id="stockError" style="color: #4f9d37; margin-bottom: 10px; font-weight: bold;"></div>

                <div class="mb-3">
                  <label for="serviceType">Tipo de Servicio</label>
                  <select id="serviceType" name="tipoServicio" required>
                    <option value="" disabled selected>Selecciona una categoría</option>
                    <option value="Comida">Comida</option>
                    <option value="Tickets">Entradas</option>
                    <option value="Otros">Otros</option>
                  </select>
                </div>
                <button type="submit" id="submitBtn" name="accion" value="Registrar Servicio" class="boton-primario" onclick="return validateForm()">Registrar Servicio</button>
              </div>
              <div class="modal-footer">
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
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

</body>


<style>
  .login {
    padding: 4px 17px;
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
    /* Ajusta el ancho según tus necesidades */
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
    color: #024e59;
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


  .menu i {
    color: var(--primary-color);
  }

  .destination__container {
    position: relative;
    padding: 5rem 0 5rem 5rem;
    flex: 1;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    align-items: center;
  }

  .bg__img__1 {
    position: absolute;
    top: 0;
    left: 50%;
    transform: translateX(-100%);
    opacity: 0.6;
    z-index: -1;
  }

  .bg__img__2 {
    position: absolute;
    bottom: 2rem;
    right: 50%;
    transform: translateX(100%);
    opacity: 0.8;
    z-index: -1;
  }

  .socials {
    position: absolute;
    top: 25rem;
    left: 0;
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
  }

  .socials::after {
    position: absolute;
    content: "";
    top: -22rem;
    left: 15px;
    height: 15rem;
    width: 2px;
    background-color: var(--white);
  }

  .socials span {
    font-size: 2rem;
    color: var(--white);
  }

  .content {
    position: relative;
    left: 25px;
  }

  .content h1 {
    margin-bottom: 1rem;
    font-size: 4.5rem;
    font-weight: 800;
    color: var(--white);
  }

  .content h1 span {
    -webkit-text-stroke: 2px var(--white);
    -webkit-text-fill-color: transparent;
  }

  .content p {

    max-width: 510px;
    margin-bottom: 2rem;
    line-height: 1.5rem;
    color: var(--white);
  }

  .content .btn {
    padding: 0.75rem 2rem;
    outline: none;
    border: none;
    font-size: 1rem;
    font-weight: 600;
    color: var(--white);
    background-color: var(--secondary-color);
    cursor: pointer;
    border-radius: 2rem;
  }

  .destination__grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;

  }



  .destination__card {
    border-radius: 2rem;
    height: 465px;
    background-color: var(--white);
    box-shadow: 2px 2px 20px rgba(0, 0, 0, 0.7);
  }

  .destination__card img {
    width: 100%;
    border-radius: 5px;
    position: relative;
    height: 42%;
    top: 0px;
    border-radius: 2rem;
  }

  .card__content {
    padding: 1rem;
    text-align: center;
  }

  .card__content h4 {
    margin-bottom: 0.5rem;
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--text-dark);
  }

  .card__content p {
    margin-bottom: 1rem;
    font-size: 0.9rem;
    line-height: 1.5rem;
    color: var(--text-light);
  }

  .card__content .btn {
    padding: 0.5rem 1rem;
    outline: none;
    border: none;
    border-radius: 15px;
    font-weight: 500;
    color: var(--white);
    background-color: var(--primary-color);
    cursor: pointer;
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

  /*////////// */

  .BEntradas {
    padding-top: 15%;
  }


  body {
    font-family: 'Arial', sans-serif;
    margin: 0;
    padding: 0;
  }

  .EjerL {
    width: 30%;
    margin: 0 auto;
    padding: 20px;
    background-color: #f9f9f9;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    margin-bottom: 10%;

  }

  .tit {
    color: #333;
    text-align: center;
  }

  .l1 {
    border: 1px solid #333;
  }

  .descr {
    color: #555;
    text-align: center;
    margin-bottom: 40px;
  }

  .btn-info {
    color: #fff;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin: 0 auto;
    align-items: center;
    display: flex;
    background-color: var(--primary-color);

  }


  /*////////// QUITA LOS COLORES DE ACRIVACIONES DEL BOTON */
  .btn-info:active,
  .btn-info:focus,
  .btn-info:hover {
    background-color: var(--primary-color) !important;
    color: #fff !important;
    box-shadow: none !important;
  }

  /* Estilos para el formulario dentro del modal */
  .modal-content {
    align-items: center;
    border: 1px solid #ccc;
    border-radius: 20px;
    padding: 20px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    background-color: #f9f9f9;
    width: 100%;
    margin: 0 auto;
    height: auto;
    position: relative;
    margin-top: 25%;
  }

  .modal-body {
    width: 90%;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }

  .mb-3 select {
    appearance: none;
    background: transparent;
    padding-right: 25px;
    background-image: linear-gradient(45deg, transparent 50%, #ccc 50%), linear-gradient(135deg, #ccc 50%, transparent 50%);
    background-position: calc(100% - 10px) center, calc(100% - 15px) center;
    background-size: 5px 5px, 5px 5px;
    background-repeat: no-repeat;
  }




  /* Ajustamos el margen cuando el menú lateral está abierto */
  .sidebar.active+section .modal-content {
    margin: 0 250px;
  }

  /* Estilo para el botón de cerrar (X) */
  .modal-header .btn-close {
    position: absolute;
    top: 20px;
    right: 20px;
    font-size: 15px;
    color: #000;
    cursor: pointer;
    background-color: var(--primary-color);

  }

  .modal-content h1 {
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 20px;
    text-align: center;
  }

  .modal-content .mb-3 {
    margin-bottom: 20px;

  }

  .modal-content label {
    margin-bottom: 15px;
    font-size: 1em;
    font-weight: bold;
  }

  .modal-content input[type="number"] {
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 1em;
    outline: none;
  }

  /* Ajuste del tamaño de la etiqueta */
  .modal-content label {
    font-size: 0.9em;
  }

  /* Ajuste de espacio entre los botones */
  .modal-content button {
    margin-top: 10px;
  }

  .modal-content button:nth-child(n+2) {
    margin-left: 10px;
  }

  .modal-content button {
    background-color: var(--primary-color);
    color: #fff;
    padding: 8px 20px;
    border: none;
    border-radius: 20px;
    font-size: 1.1em;
    cursor: pointer;
    transition: background-color 0.2s;
  }

  .modal-content button:hover {
    background-color: var(--primary-color);
  }


  .custom-alert {
    display: flex;
    justify-content: center;
    align-items: center;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 1000;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }

  .alert-box {
    background-color: #fff;
    border: 1px solid #ccc;
    padding: 20px;
    max-width: 400px;
    text-align: center;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
  }

  .alert-text {
    margin-bottom: 15px;
    font-size: 16px;
    color: #333;
  }

  .accept-button {
    padding: 10px 15px;
    background-color: #007bff;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }

  .accept-button:hover {
    background-color: #0056b3;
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

<script>
  document.addEventListener('DOMContentLoaded', function() {
    var message = '<?php echo isset($_GET['message']) ? $_GET['message'] : ''; ?>';

    if (message !== '') {
      // Crear la alerta y evitar que se cierre el modal
      var alertContainer = document.createElement('div');
      alertContainer.className = 'custom-alert';
      var alertBox = document.createElement('div');
      alertBox.className = 'alert-box';

      // Agregar el texto con estilo
      var alertText = document.createElement('div');
      alertText.className = 'alert-text';
      alertText.textContent = message;
      alertBox.appendChild(alertText);

      // Agregar el botón "Aceptar"
      var acceptButton = document.createElement('button');
      acceptButton.className = 'accept-button';
      acceptButton.textContent = 'Aceptar';
      acceptButton.addEventListener('click', function() {
        document.body.removeChild(alertContainer);
      });

      alertBox.appendChild(acceptButton);
      alertContainer.appendChild(alertBox);
      document.body.appendChild(alertContainer);
    }
  });


  // Función para validar el formulario antes de enviar
  function validateForm() {
    var serviceType = document.getElementById('serviceType').value;
    var servicePrice = parseFloat(document.getElementById('servicePrice').value);
    var serviceStock = parseInt(document.getElementById('serviceStock').value);

    // Validar que el precio no sea mayor a 100
    if (servicePrice > 100) {
      document.getElementById('priceError').innerText = "El precio no puede ser mayor que 100$.";
      return false;
    }

    // Validar que el stock no sea mayor a 10000
    if (serviceStock > 1000) {
      document.getElementById('stockError').innerText = "El stock no puede ser mayor que 1000 unidades.";
      return false;
    }

    // Validar que el precio y el stock no sean 0
    if (servicePrice <= 0) {
      document.getElementById('priceError').innerText = "El precio debe ser mayor que 0$.";
      return false;
    }

    if (serviceStock <= 0) {
      document.getElementById('stockError').innerText = "El stock debe ser mayor que 0.";
      return false;
    }

    // Validar el stock máximo para el tipo de servicio "Entrada"
    if (serviceType === 'Tickets' && serviceStock > 1000) {
      document.getElementById('stockError').innerText = "Para el tipo de servicio 'Entrada', el stock máximo permitido es de 1000.";
      return false;
    }



    return true;
  }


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


</html>