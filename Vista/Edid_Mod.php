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

$condicion = false;


?>
       



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar y Eliminar</title>

    <link
      href="https://cdn.jsdelivr.net/npm/remixicon@4.0.0/fonts/remixicon.css"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
    />

    
</head>
<body>
   
<section>

<header>
      <input type ="checkbox" name ="" id ="chk1">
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
              <?php if ($rango === "administrador" || $rango === "Administrador" ) { ?>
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


        <main>
            <form action ="../Model/EdiyMod.php" method="post" >
                <label for="searchInput">Buscar:</label>
                <input type="text" id="searchInput" name="nombreP" placeholder="Escribe tu búsqueda aquí" required>
                <button  type = "submit" >Buscar</button>
                
            </form>
            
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
  background: linear-gradient(
    to right,
    rgba(2, 82, 89, 0.9),
    rgba(255, 255, 255, 0)
  ),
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


header{
    width:100%;
    height: 80px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: fixed;
    z-index: 99;
    box-shadow: 0 0 5px #2b2a2a;
   
    padding: 0.5rem 1rem;
    /*gap: 1rem;*/
    background: linear-gradient(
      to right,
      rgba(2, 82, 89, 0.9),
      rgba(255, 255, 255, 0)
    ),
    url("../imagenes/backgr.jpg");
  background-position: center center;
  background-size: cover;
  background-repeat: no-repeat;
  background-attachment: fixed;
}

#chk1{
    display: none;
     
     
}
i{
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

header .search-box{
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

.search i{
  color: var(--primary-color);
}

header ul {
    flex:2;
    display: flex;
    justify-content: space-evenly;
}
header ul li{
    list-style: none;
}
header ul li a{
    text-decoration: none;
    color:#fff;
    font-weight: 600;
    text-transform: uppercase;
    padding: 10px 15px;
}
header ul li a:hover{
    border-bottom: 2px solid cadetblue;
}
header .menu{
    font-size: 2.5em;
    display: none;
}
@media(max-width:1000px){
    .search-box button{
        position: absolute;
    }
    header ul{
        position: fixed;
        top:100px;
        right: -100%;
        background: rgba(0,0,0,0.5);
        height: calc(100vh - 100px);
        width:50%;
        flex-direction: column;
        align-items: center;
        transition: right 0.5s linear;
    }
     
    header .menu{
        display: block;
        width:100px;
        text-align: center;
        color: #000;
    }
    #chk1:checked ~ ul{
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

.menu i{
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

  .BEntradas{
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
/*//////////////////////////// */
        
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

    *{
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins',sans-serif;
    }

    :root{
        --clr:#fff;
    }

    body{
      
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
    /*  Cuadro de busqueda  */
    /*----------------*/
    form {
            display: flex;
            align-items: center;
            max-width: 400px;
            margin: 0 auto;
            border: 2px solid #ccc;
            border-radius: 25px;
            padding: 10px;
            background-color: #f9f9f9;
            margin-top: 5%;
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
            background-color: #129392;
        }
    </style>

</body>

</html>
