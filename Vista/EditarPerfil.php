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

  <?php
  include("../config/LoginBD.php");

  if (isset($_SESSION['usuario'])) { // Verifica si la variable $_SESSION['usuario'] está establecida
    $usuario = $_SESSION['usuario'];
    $sql = "SELECT * FROM usuarios WHERE usuario = '$usuario'";
    $resultado = mysqli_query($conn, $sql);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
      $usuario = mysqli_fetch_assoc($resultado);
      // Obtener los datos del usuario para mostrarlos en los campos del formulario
      $nombre = isset($usuario['Nombre']) ? $usuario['Nombre'] : '';
      $apellido = isset($usuario['apellido']) ? $usuario['apellido'] : '';
      $correo = isset($usuario['correo']) ? $usuario['correo'] : '';
      $direccion = isset($usuario['direccion']) ? $usuario['direccion'] : '';
      $telefono = isset($usuario['telefono']) ? $usuario['telefono'] : '';
      $cedula = isset($usuario['cedula']) ? $usuario['cedula'] : '';
      $fotoU = isset($usuario['fotoU']) ? $usuario['fotoU'] : '';
    } else {
      echo "Error al obtener la información del usuario.";
    }
  } else {
    echo "La sesión no ha sido iniciada o el usuario no está establecido.";
  }

  // Si se envió el formulario, se actualizarán los datos en la base de datos
  if (isset($_POST['editar_perfil'])) {
    $nuevoNombre = $_POST['nombre'];
    $nuevoApellido = $_POST['apellido'];
    $nuevoCorreo = $_POST['correo'];
    $nuevaDireccion = $_POST['direccion'];
    $nuevoTelefono = $_POST['telefono'];
    $nuevaCedula = $_POST['cedula'];

    // Si se seleccionó una nueva imagen de perfil, se actualizará también
    if ($_FILES['fotoU']['name'] != '') {
      $fotoNombre = $_FILES['fotoU']['name'];
      $fotoTmp = $_FILES['fotoU']['tmp_name'];
      $fotoTamaño = $_FILES['fotoU']['size'];
      $fotoError = $_FILES['fotoU']['error'];
      $fotoTipo = $_FILES['fotoU']['type'];

      // Verificar si la imagen es válida
      $permitidos = array("image/jpg", "image/jpeg", "image/png");
      if (in_array($fotoTipo, $permitidos) && $fotoTamaño < 5000000) {
        $ruta = "../img/fotos_perfil/" . $fotoNombre;
        move_uploaded_file($fotoTmp, $ruta);
        $fotoU = $ruta;
      } else {
        echo "Error al cargar la imagen. Asegúrate de que sea en formato JPG, JPEG o PNG y que su tamaño sea menor a 5MB.";
      }
    }

    // Actualizar los datos del usuario en la base de datos
    $sql = "UPDATE usuarios SET Nombre = '$nuevoNombre', apellido = '$nuevoApellido', correo = '$nuevoCorreo', direccion = '$nuevaDireccion', telefono = '$nuevoTelefono', cedula = '$nuevaCedula', fotoU = '$fotoU' WHERE usuario = '$usuario'";
    if (mysqli_query($conn, $sql)) {
      // Redireccionar a la página de perfil después de guardar los cambios
      header("Location: perfil.php");
      exit();
    } else {
      echo "Error al actualizar los datos del usuario: " . mysqli_error($conn);
    }
  }
  ?>


  <section class="Conten">
    <div class="container">
      <div class="service-container">
        <form action="../Model/editarP.php" method="post" class="Formulario" enctype="multipart/form-data">
          <h3>Editar Perfil</h3>
          <div class="form-group">
            <label for="user-name">Nombre</label>
            <input type="text" id="user-name" name="nombre" value="<?php echo $nombre; ?>" required pattern="[A-Za-záéíóúÁÉÍÓÚñÑ]+" title="Ingrese solo un nombre, no se permiten números">
          </div>

          <div class="form-group">
            <label for="user-lastname">Apellido</label>
            <input type="text" id="user-lastname" name="apellido" value="<?php echo $apellido; ?>" required pattern="[A-Za-záéíóúÁÉÍÓÚñÑ]+" title="Ingrese solo un apellido, no se permiten números">
          </div>

          <div class="form-group">
            <label for="user-email">Correo</label>
            <input type="email" id="user-email" name="correo" value="<?php echo $correo; ?>" required>
          </div>

          <div class="form-group">
            <label for="user-address">Dirección</label>
            <input type="text" id="user-address" name="direccion" value="<?php echo $direccion; ?>" required>
          </div>

          <div class="form-group">
            <label for="user-address">Cédula</label>
            <input type="number" id="user-cedula" name="cedula" value="<?php echo $cedula; ?>" required>
            <span class="error-message" style="color: black;"></span>
          </div>

          <div class="form-group">
            <label for="user-phone">Teléfono</label>
            <input type="tel" id="user-phone" name="telefono" value="<?php echo $telefono; ?>" required pattern="09[0-9]{8}" title="Ingrese un número de teléfono válido que empiece con 09 y tenga 10 dígitos en total">
          </div>

          <div class="form-group">
            <label for="user-photo">Foto de Perfil</label>
            <input type="file" id="user-photo" name="fotoU" accept="image/*">
          </div>

          <?php
          // Mostrar el mensaje si existe
          if (isset($_GET['message'])) {
            echo '<p class="mensaje">' . $_GET['message'] . '</p>';
          }
          ?>

          <button type="submit" class="add-to-cart-button" name="editar_perfil">Guardar Cambios</button>
        </form>
      </div>

    </div>
  </section>




</body>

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

  /*/////// HEADER ///////// */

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


  /*////// */

  .Conten {
    padding-top: 5%;
  }



  /* ///////////////////////////*/

  /*///ESTILO DEL FORMULARIO */
  .service-container {
    align-items: center;
    border: 1px solid #ccc;
    border-radius: 20px;
    padding: 50px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    background-color: #f9f9f9;
    width: 550px;
    margin: 0 auto;
    height: 700px;
    font-size: 13px;
  }

  .service-container h3 {
    font-size: 30px;
    font-weight: bold;
    margin-bottom: 25px;
    text-align: center;
  }

  .service-container .form-group {
    margin-bottom: 25px;
  }

  .service-container label {
    font-size: 1em;
    font-weight: bold;
  }

  .service-container input[type="text"],
  .service-container input[type="number"],
  .service-container form input[type="email"],
  .service-container form input[type="tel"],
  .service-container select,
  .service-container textarea {
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 1em;
    outline: none;
  }

  .service-container textarea {
    resize: vertical;
  }

  .service-container select {
    appearance: none;
    background: transparent;
    padding-right: 25px;
    background-image: linear-gradient(45deg, transparent 50%, #ccc 50%), linear-gradient(135deg, #ccc 50%, transparent 50%);
    background-position: calc(100% - 10px) center, calc(100% - 15px) center;
    background-size: 5px 5px, 5px 5px;
    background-repeat: no-repeat;
  }

  .service-container button {
    background-color: #00605f;
    color: #fff;
    padding: 8px 20px;
    border: none;
    border-radius: 20px;
    font-size: 1.1em;
    cursor: pointer;
    transition: background-color 0.2s;
  }

  .service-container button:hover {
    background-color: #0c9796;
  }

  .service-description {
    font-size: 1.1em;
    margin: 0 auto;
    margin-bottom: 7px;
    text-align: justify;
    max-width: 100%;
    overflow-wrap: break-word;
  }
</style>

</html>