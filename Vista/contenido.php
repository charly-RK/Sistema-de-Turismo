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
  <title>La Mano de la Pachamama</title>

  <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
  <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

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



  <section>
    <div class="container">

      <div class="destination__container">



        <div class="socials">

          <a href="https://www.facebook.com/elvuelodelcondorEC/"><i class="ri-facebook-fill"></i></a>
          <a href="https://www.instagram.com/elvuelodelcondor.ec/"><i class="ri-instagram-line"></i></a>
          <a href="https://www.youtube.com/watch?v=3HKCcR9jPYA"><i class="ri-youtube-fill"></i></a>
        </div>
        <div class="content">
          <h1>MANOS<br /> DE LA<br /><span>PACHAMAMA</span></h1>
          <p>

            La Mano de la Pachamama, un asombroso mirador en Ecuador que se
            asemeja a una mano emergente de la naturaleza, ha sido erigido
            en la ciudad de Baños de Agua Santa Santa, tomando inspiración
            de otros monumentos de renombre mundial..

          </p>
          <a href="../Vista/ManosP.php" class="btn">Ver más</a>
        </div>
        <div class="destination__grid">
          <div class="destination__card">
            <img src="../imagenes/T1.jpg" alt="destination" />
            <div class="card__content">
              <h4>Manos de la Pacahamama</h4>
              <p>
                Las Manos de la Pachamama no solo representan un mirador excepcional, sino que constituyen una manifestación artística que fusiona la esencia humana con la flora y fauna circundante.
              </p>
              <button class="btn">Leer más</button>
            </div>
          </div>
          <div class="destination__card">
            <img src="../imagenes/T2.jpg" alt="destination" />
            <div class="card__content">
              <h4>Puente colgante</h4>
              <p>
                Explorar este puente colgante se convierte en una aventura que combina la emoción del entorno elevado con la tranquilidad de saber que se han tomado todas las precauciones para garantizar la seguridad de cada participante.
              </p>
              <button class="btn">Leer más</button>
            </div>
          </div>
          <div class="destination__card">
            <img src="../imagenes/T3.jpg" alt="destination" />
            <div class="card__content">
              <h4>Columpios extremos</h4>
              <p>
                Contamos con dos emocionantes columpios extremos situados en una montaña con un desnivel de 700 metros, en el impresionante encañonado del río Ulba.
              </p>
              <button class="btn">Leer más</button>
            </div>
          </div>
        </div>
      </div>
    </div>

  </section>


  <section class="section__container travel__container" id="travel">
    <div class="travel__image">
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15954.487316712437!2d-78.43091365273688!3d-1.403222927336269!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x91d3918bcddb68d1%3A0x6dc3f85d8e127eae!2sLA%20MANO%20DE%20LA%20PACHAMAMA!5e0!3m2!1ses!2sec!4v1706834167389!5m2!1ses!2sec" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
    <div class="travel__content">
      <h2 class="section__header">Dirección</h2>
      <p class="section__description">
        La Mano de la Pachamama se encuentra al borde de una de las quebradas que descienden del
        volcán Tungurahua, se construyó con gran detalle y decorado con temas que asemejan un
        bosque o la naturaleza biodiversa que rodea a Runtun y la Ciudad de Baños de Agua Santa. <br>
        <br> - Vía a Runtun Km 7,5 <br>
        - Baños - Ecuador <br>
        - A 7 min. del Café del Cielo y el Hotel Luna Volcán, Adventure SPA. <br>
      </p>
      <a href="https://www.google.com/search?sca_esv=cd001f959442fb9e&sxsrf=ACQVn09CfiuBkuf1SB_
3bYUJgHWVWDZ2A:1706478812126&q=la+mano+de+la+pachamama+ubicacion&npsic=
0&rflfq=1&rldoc=1&rllag=-1403222,-
78420613,1348&tbm=lcl&sa=X&ved=2ahUKEwjdhqf7iIGEAxV7soQIHUxnC_EQtgN6BAgVEAE&b
iw=1366&bih=679&dpr=1#rlfi=hd:;si:;mv:[[-1.3915878,-78.4136006],[-1.4148581,-
78.4276272]];tbs:lrf:!1m4!1u2!2m2!2m1!1e1!2m1!1e2!3sIAE,lf:1,lf_ui:2" class="btn">Ubicación</a>


    </div>
  </section>

  <section class="section__container explore__container" id="explore">
    <div class="explore__content">
      <h2 class="section__header">
        "Descubre Joyas ocultas una,<br /> Experiencia Única"
      </h2>
      <!--<button class="btn">Learn More</button>-->

    </div>
    <div class="explore__wrapper">
      <div class="explore__wrapper-inner">
        <img src="../imagenes/Gall1.jpg" alt="explore" />
        <img src="../imagenes/Gall2.jpg" alt="explore" />
        <img src="../imagenes/Gall3.jpg" alt="explore" />
        <img src="../imagenes/Gall4.jpg" alt="explore" />
      </div>
    </div>
  </section>

  <section class="section__container discover__container" id="discover">
    <h2 class="section__header">
      "Experiencias a Medida y Capturas Inolvidables"
    </h2>
    <div class="discover__grid">
      <div class="discover__destination">
        <div class="discover__destination__image">
          <img src="../imagenes/Gall1.jpg" alt="destination" />
          <img src="../imagenes/T2.jpg" alt="destination" />

        </div>
        <h4>Disfruta de Nuestras Actividades</h4>
        <p class="section__description">
          Sumérgete en una experiencia única y descubre la diversidad de actividades que tenemos para ofrecer. ¡Haz de tus recuerdos algo extraordinario!
        </p>
        <a href="../Controlador/Controlador.php?campo=3" class="btn">Ver Actividades</a>
      </div>
      <div class="discover__plan">
        <div class="discover__plan__content">
          <h4>Entradas: <br />Descubre y Disfruta al Máximo</h4>
          <p class="section__description">
            Te invitamos a explorar nuestras exclusivas ofertas de entradas para las atracciones más destacadas. Obtén tus boletos con nosotros y asegúrate de no perderte nada durante tu viaje.
          </p>
          <a href="../Controlador/Controlador.php?campo=2" class="btn">Comprar</a>
        </div>
        <img src="../imagenes/entradas.png" alt="plan" />
      </div>
      <div class="discover__guide">

        <!--
          <div class="discover__guide__content">
            <h4>si  se añade algo mas<br />iguaba</h4>
            <p class="section__description">
              
            </p>
            <button class="btn">Learn More</button>
          </div>
          <div class="discover__guide__image">
            <img src="assets/guide.png" alt="guide" />
          </div>
          -->

      </div>
    </div>




  </section>


  <div class="chatbot-container">

    <div class="chatbot-icon-container">

      <img class="robot-icon" src="../imagenes/ov1.png" alt="Robot Icon">
    </div>
    <div class="chatbot-widget">
      <div class="chatbot-header">
        Chatbot
        <button class="close-button">X</button>
      </div>
      <div class="chatbot-messages">
        <!-- Aquí se mostrarán los mensajes del chatbot y del usuario -->
        <div class="message chatbot-message">Hola, ¿en qué puedo ayudarte hoy?</div>
      </div>
      <div class="chatbot-input">
        <input type="text" placeholder="Escribe tu mensaje...">
        <button class="send-button">Enviar</button>
      </div>
    </div>
  </div>


  <footer class="footer">
    <div class="section__container footer__container">
      <h2 class="section__header"> ¡Tu viaje comienza con nosotros!</h2>
      <div class="footer__socials">
        <a href="https://www.facebook.com/elvuelodelcondorEC/"><i class="ri-facebook-fill"></i></a>
        <a href="https://www.youtube.com/@elvuelodelcondorec4037"><i class="ri-youtube-fill"></i></a>
        <a href="https://www.instagram.com/elvuelodelcondor.ec/"><i class="ri-instagram-fill"></i></a>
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

  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script src="main.js"></script>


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


    ////////////////
    // CHATBOT  ////
    ////////////////
    const chatbotIcon = document.querySelector('.robot-icon');
    const chatbotWidget = document.querySelector('.chatbot-widget');
    const closeButton = document.querySelector('.close-button');
    const chatbotMessages = document.querySelector('.chatbot-messages');
    const chatbotInput = document.querySelector('.chatbot-input input');
    const sendButton = document.querySelector('.send-button');

    // Función para mostrar el chatbot al hacer clic en el ícono
    chatbotIcon.addEventListener('click', () => {
      chatbotIcon.style.display = 'none';
      chatbotWidget.classList.add('active');
    });

    // Función para ocultar el chatbot al hacer clic en el botón de cerrar
    closeButton.addEventListener('click', () => {
      chatbotIcon.style.display = 'block';
      chatbotWidget.classList.remove('active');
    });

    // Función para enviar el mensaje del usuario y obtener una respuesta del chatbot
    function sendMessage() {
      const userInput = chatbotInput.value;
      appendMessage(userInput, 'user-message');

      // Aquí agregamos la lógica para ofrecer el PDF si el mensaje del usuario contiene "manual"
      if (userInput.toLowerCase().includes('manual')) {
        // Crea el enlace para descargar el PDF
        const pdfLink = document.createElement('a');
        pdfLink.href = '../ayuda/manual.html'; // Reemplaza 'ruta/al/manual.pdf' con la ruta real al archivo PDF
        //pdfLink.download = 'manual.pdf';
        pdfLink.textContent = 'Ir al manual';

        // Agrega el enlace como respuesta del chatbot
        appendMessage(pdfLink.outerHTML, 'chatbot-message');
      } else {
        // Respuesta predeterminada si no se encuentra una coincidencia
        const chatbotResponse = 'Lo siento, no entiendo tu solicitud.';
        appendMessage(chatbotResponse, 'chatbot-message');
      }

      // Simula un retardo de respuesta del chatbot (puedes eliminar esto en la implementación real)
      setTimeout(() => {
        chatbotInput.value = ''; // Limpia el campo de entrada después de enviar el mensaje
      }, 1000); // Retardo de 1 segundo para simular la respuesta del chatbot
    }

    // Función para agregar un mensaje al contenedor de mensajes
    function appendMessage(message, type) {
      const messageContainer = document.createElement('div');
      messageContainer.classList.add('message', type);
      messageContainer.innerHTML = message;
      chatbotMessages.appendChild(messageContainer);
      chatbotMessages.scrollTop = chatbotMessages.scrollHeight; // Desplaza automáticamente hacia abajo para mostrar el último mensaje
    }

    // Escucha el evento clic en el botón de enviar
    sendButton.addEventListener('click', sendMessage);

    // Escucha el evento 'Enter' en el input para enviar el mensaje al presionar la tecla Enter
    chatbotInput.addEventListener('keypress', (event) => {
      if (event.key === 'Enter') {
        sendMessage();
      }
    });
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

    .socials a {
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

    .section__container {
      max-width: var(--max-width);
      margin: auto;
      padding: 5rem 1rem;
    }

    .section__header {
      margin-bottom: 1rem;
      font-size: 3rem;
      font-weight: 700;
      line-height: 3.5rem;
      color: var(--text-dark);
      margin-left: 60px;
    }

    .section__description {
      margin-bottom: 2rem;
      max-width: 500px;
      font-weight: 500;
      font-size: 21px;
    }

    .btn {
      width: fit-content;
      padding: 1rem 2rem;
      outline: none;
      border: none;
      font-size: 0.9rem;
      color: var(--white);
      background-color: var(--primary-color);
      border-radius: 5rem;
      box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.2);
      transition: 0.3s;
      cursor: pointer;
    }

    .btn:hover {
      background-color: var(--primary-color-dark);
    }

    img {
      display: flex;
      width: 100%;
    }

    a {
      text-decoration: none;
    }

    html,
    body {
      scroll-behavior: smooth;
    }

    body {
      font-family: "Poppins", sans-serif;
    }


    .travel__container {
      display: grid;
      gap: 2rem;
    }

    .travel__image img {
      max-width: 450px;
      margin-inline: auto;
      border-radius: var(--border-radius);
      box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.2);
    }

    .travel__content img {
      margin-top: 4rem;
      max-width: 300px;
    }

    .explore__container {
      padding-block: 0;
      display: grid;
      gap: 2rem;
      background-color: #ece8f7;
      border-radius: var(--border-radius);
      overflow-y: hidden;
    }

    .explore__content {
      padding-block: 5rem;
      display: grid;
      place-content: center;
    }

    .explore__wrapper {
      display: none;
    }

    .explore__content .section__header {
      margin-bottom: 2rem;
    }

    .discover__container .section__header {
      text-align: center;
    }

    .discover__grid {
      margin-top: 4rem;
      display: grid;
      gap: 1rem;
    }

    .discover__grid h4 {
      margin-bottom: 1rem;
      font-size: 2rem;
      font-weight: 600;
      line-height: 2rem;
    }

    .discover__destination {
      overflow: hidden;
      padding: 2rem;
      border-radius: var(--border-radius);
      background-color: #fadcde;
    }

    .discover__destination__image {
      margin-bottom: 2rem;
      display: flex;
      align-items: center;
      gap: 1rem;
      justify-content: center;
    }

    .discover__destination__image img {
      max-width: 250px;
      border-radius: var(--border-radius);
      box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.2);
    }

    .discover__plan {
      background-color: #faf4de;
      border-radius: var(--border-radius);
      overflow: hidden;
    }

    .discover__plan__content {
      padding-block: 2rem 0;
      padding-inline: 2rem;
    }

    .discover__plan img {
      transform: translateX(2rem);
      filter: drop-shadow(5px 5px 10px rgba(0, 0, 0, 0.2));

      display: flex;
      width: 55%;
      margin: 0 auto;

    }

    .discover__guide {
      display: grid;
      align-items: center;
      border-radius: var(--border-radius);
      background-color: #f8f7f5;
    }

    .discover__guide__content {
      padding: 2rem;
      max-width: 500px;
      margin-inline: auto;
    }

    .discover__guide img {
      max-width: 450px;
      margin-inline: auto;
      filter: drop-shadow(5px 5px 10px rgba(0, 0, 0, 0.2));
    }


    .customer__card {
      position: relative;
      isolation: isolate;
    }

    .customer__image {
      border-radius: var(--border-radius);
    }

    .customer__user {
      position: absolute;
      top: 2rem;
      right: 2rem;
      width: 60px;
      border-radius: 1rem;
      box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.2);
    }

    .customer__card__content {
      position: absolute;
      bottom: 1rem;
      left: 1rem;
      width: calc(100% - 2rem);
      padding: 1rem;
      font-weight: 500;
      color: var(--text-dark);
      backdrop-filter: blur(5px);
      background-color: rgba(255, 255, 255, 0.7);
      box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.2);
      border-radius: 1.25rem;
    }


    /*////////////TESTIMONIOS///////////*/
    #testimonios {
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      width: 100%;
    }


    .testimonio-box-container {
      display: flex;
      justify-content: center;
      align-items: center;
      flex-wrap: wrap;
      width: 100%;
    }



    .testimonio-box {
      width: 500px;
      box-shadow: 2px 2px 30px rgba(0, 0, 0, 0.2);
      background-color: #e9e9e9;
      padding: 20px;
      margin: 15px;
      cursor: pointer;
      border-radius: 20px;
    }

    .profile-img {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      overflow: hidden;
      margin-right: 10px;
    }

    .profile-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center;
    }

    .profile {
      display: flex;
      align-items: center;
    }

    .name-user {
      display: flex;
      flex-direction: column;
    }

    .name-user strong {
      color: #3d3d3d;
      font-size: 1.1rem;
      letter-spacing: 0.5px;
    }

    .name-user span {
      color: #979797;
      font-size: 0.8rem;
    }

    .reviews {
      color: #f9d71c;
    }

    .box-top {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .client-comment p {
      font-size: 0.9rem;
      color: #4b4b4b;
    }

    .testimonio-box:hover {
      transform: translateY(-10px);
      transition: all ease 0.3s;
    }

    @media(max-width:1060px) {
      .testimonio-box {
        width: 45%;
        padding: 10px;
      }
    }


    @media(max-width:790px) {
      .testimonio-box {
        width: 100%;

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

    @media (width > 560px) {
      .discover__guide {
        grid-template-columns: repeat(2, 1fr);
        align-items: center;
      }
    }

    @media (width > 768px) {
      .header__container {
        grid-template-columns: repeat(2, 1fr);
        align-items: center;
        text-align: left;
      }

      .header__image {
        grid-area: 1/2/2/3;
      }

      .header__content .section__description {
        margin-inline-start: unset;
      }

      .header__btns {
        justify-content: flex-start;
      }

      .travel__container {
        grid-template-columns: repeat(2, 1fr);
        align-items: center;
      }

      .explore__container {
        grid-template-columns: repeat(2, 1fr);
      }

      .explore__content {
        padding-block: 10rem;
      }

      .explore__wrapper {
        display: block;
        position: relative;
        isolation: isolate;
      }

      .explore__wrapper-inner {
        position: absolute;
        width: 100%;
        display: grid;
        gap: 1rem;
        animation: scroll 15s linear infinite;
      }

      .explore__wrapper-inner img {
        max-width: 350px;
        margin-inline: auto;
        border-radius: var(--border-radius);
        box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.2);
      }

      @keyframes scroll {
        to {
          transform: translateY(calc(-50% - 0.5rem));
        }
      }

      .discover__grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .discover__guide {
        grid-column: 1/3;
      }
    }










    /*///////////// */
    /*    CHATBOT   */
    /*///////////// */


    .robot-icon {
      width: 135px;
      height: 115px;
      color: #fff;
      border-radius: 50%;
      cursor: pointer;
      animation: robotBounce 1s infinite alternate;
    }

    @keyframes robotBounce {
      0% {
        transform: translateY(0);
      }

      100% {
        transform: translateY(-10px);
      }
    }

    .chatbot-icon-container {
      position: absolute;
      top: -30px;
      right: 8px;
    }

    .chatbot-widget {
      position: absolute;
      top: calc(100% + -300px);
      left: 0;
      display: none;
      animation: slideUp 0.5s ease;
      background-color: #f9f2ff;
      border-radius: 20px;
      height: 350px;
      width: 280px;
    }

    .chatbot-widget.active {
      display: block;
    }

    @keyframes slideUp {
      0% {
        transform: translateY(100%);
      }

      100% {
        transform: translateY(0);
      }
    }

    .chatbot-header {
      background-color: #00605f;
      color: #fff;
      padding: 10px;
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
      display: flex;
      justify-content: space-between;
    }

    .close-button {
      background: none;
      border: none;
      color: #fff;
      font-size: 16px;
      cursor: pointer;
    }

    .chatbot-messages {
      max-height: 300px;
      overflow-y: auto;
      padding: 10px;
    }

    .message {
      background-color: #fff;
      padding: 8px;
      margin-bottom: 8px;
      border-radius: 5px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      font-size: 14px;
      clear: both;
    }

    .user-message {
      background-color: #edf5ff;
      margin-left: auto;
      margin-right: 10px;
      float: right;
    }

    .chatbot-message {
      background-color: #f9f2ff;
      margin-left: 10px;
      float: left;
    }

    .chatbot-input {
      display: flex;
      padding: 10px;
      position: relative;
      top: 170px;
      left: 0px;
    }

    input[type="text"] {
      flex: 1;
      padding: 8px;
      border: 1px solid #ddd;
      border-radius: 5px 0 0 5px;
    }

    .send-button {
      padding: 8px 15px;
      background-color: #00605f;
      color: #fff;
      border: none;
      border-radius: 0 5px 5px 0;
      cursor: pointer;
    }

    .user-message {
      background-color: #edf5ff;
      margin-left: auto;
    }

    .chatbot-message {
      background-color: #f9f2ff;
      margin-right: auto;
    }

    .chatbot-container {
      position: fixed;
      bottom: 10%;
      right: 20px;
      border-radius: 10px;
      font-family: Arial, sans-serif;
      width: 280px;
      max-width: 100%;
      z-index: 9999;
    }



    .message {
      background-color: #fff;
      padding: 8px;
      margin-bottom: 8px;
      border-radius: 5px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      font-size: 14px;
    }

    .user-message {
      background-color: #edf5ff;
      margin-left: auto;
      margin-right: 10px;
    }

    .chatbot-message {
      background-color: #f9f2ff;
      margin-left: auto;
      margin-left: 10px;

    }
  </style>

</body>

</html>