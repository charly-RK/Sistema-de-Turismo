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
  }
}

$_SESSION['rango'] = $rango;
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Modificar Servicio</title>
  <link
    href="https://cdn.jsdelivr.net/npm/remixicon@4.0.0/fonts/remixicon.css"
    rel="stylesheet" />
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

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

  <section class="Conten">
    <div class="container">

      <div class="p1">
        <h2 class="tit">PERFIL</h2>
        <?php

        include("../Model/perfil.php");
        ?>

      </div>
  </section>




</body>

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


  /*////// */

  .Conten {
    padding-top: 5%;
  }



  /* ///////////////////////////*/

  /*///ESTILO DEL FORMULARIO */

  /* ///////////////////////////*/

  main {

    animation: slideIn 1s ease-out;

  }

  .p1 {
    margin-top: 100px;
  }

  .tit {

    text-align: center;
    margin-bottom: 1%;
    position: relative;

  }

  .edit-profile-button:hover {
    background-color: #894e99;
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



  /* Estilos del contenedor del perfil */
  .profile-container {
    max-width: 600px;
    margin: 0 auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);

  }

  /* Estilos de la imagen de perfil */
  .profile-image {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 20px;
  }

  .profile-image img {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
  }

  /* Estilos de los detalles del perfil */
  .profile-details {
    line-height: 1.6;
    text-align: left;
  }

  /* Estilos del nombre y nivel del perfil */
  .profile-name {
    display: flex;
    font-size: 18px;
    color: #48216c;
    justify-content: center;
    align-items: center;
    margin-bottom: 0px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    white-space: nowrap;
  }

  .pot1 {
    margin-left: 25%;


  }

  .profile-username {
    font-size: 14px;
    text-align: center;
    text-transform: uppercase;
    color: #48216c;
    margin-bottom: 25px;
  }

  .edit-button {
    text-decoration: none;
    margin-left: 80%;
  }

  /* Estilos del resto de información del perfil */
  .profile-email,
  .profile-address,
  .profile-phone,
  .profile-phone {
    font-size: 16px;
    color: #000000;
    margin-bottom: 5px;
  }

  /* Estilos del botón de editar perfil */
  .edit-profile-button {
    display: block;
    margin-top: 30px;
    padding: 10px 20px;
    background-color: #48216c;
    color: #fff;
    text-decoration: none;
    text-align: center;
    border-radius: 5px;
    font-size: 18px;
    font-weight: bold;
    transition: background-color 0.3s;
  }

  .p1 {
    margin-top: 100px;
  }

  .tit {

    text-align: center;
    margin-bottom: 1%;
    position: relative;

  }

  .edit-profile-button:hover {
    background-color: #894e99;
  }
</style>

</html>