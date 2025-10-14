<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="./estilos.css">
    <title>Login</title>
</head>

<body>

    <div class="container" id="container">
        <div class="form-container sign-up">
            <form action="registro.php" method="POST">
                <h1>Regístrate</h1>
                <div class="social-icons">
                    <!-- Si quieren agregar los iconos eliminar las etiquetas de los inicios -->

                    <!-- <a href="#" class="icon"><i class="fa-brands fa-google-plus-g"></i></a>
                    <a href="#" class="icon"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="icon"><i class="fa-brands fa-github"></i></a>
                    <a href="#" class="icon"><i class="fa-brands fa-linkedin-in"></i></a>
                    -->
                </div>
                <span>Añade un usuario, nombre, apellido y tu correo electrónico para registrarte.</span>
                <input type="text" placeholder="Usuario" name="usuario">
                <input type="text" placeholder="Nombre" name="nombre">
                <input type="text" placeholder="Apellido" name="apellido">
                <input type="email" placeholder="Correo" name="correo">
                <input type="password" placeholder="Contraseña" name="contrasena">

                <?php
                // Incluimos el archivo login.php para obtener el mensaje de éxito o error
                include('./registro.php');

                if (isset($_GET['message1'])) {
                    echo '<p class="message1" id="message1">' . $_GET['message1'] . '</p>';
                }

                ?>

                <button type="submit">Registrarse</button>
            </form>
        </div>


        <div class="form-container sign-in">
            <form action="login.php" method="POST">
                <h1>Iniciar Sesión</h1>
                <div class="social-icons">
                    <!-- Si quieren agregar los iconos eliminar las etiquetas de los inicios -->

                    <!--  <a href="#" class="icon"><i class="fa-brands fa-google-plus-g"></i></a>
                    <a href="#" class="icon"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="icon"><i class="fa-brands fa-github"></i></a>
                    <a href="#" class="icon"><i class="fa-brands fa-linkedin-in"></i></a>
                    -->
                </div>
                <span>Usa tu Usuario y Contraseña</span>
                <input type="text" placeholder="Usuario" name="username" /> <!-- Cambiado a "username" -->
                <input type="password" placeholder="Contraseña" name="password"> <!-- Cambiado a "password" -->
                <!-- 
                <a href="#">¿Olvidaste tu contraseña?</a>
                -->
                <?php
                // Incluimos el archivo login.php para obtener el mensaje de éxito o error
                include('./login.php');

                if (isset($_GET['message'])) {
                    echo '<p class="message" id="message">' . $_GET['message'] . '</p>';
                }

                if (isset($_GET['message2'])) {
                    echo '<p class="message2" id="message2">' . $_GET['message2'] . '</p>';
                }
                ?>
                <button type="submit">Iniciar Sesión</button>
            </form>
        </div>
        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h1>Iniciar Sesión</h1>
                    <p>¿Ya tienes una cuenta? Ingresa ahora para seguir descubriendo los tesoros de nuestro destino turístico</p>
                    <button class="hidden" id="login">Iniciar Sesión</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>¡Bienvenido a Manos de la Pachamama!</h1>
                    <p>¿Eres nuevo en Manos de la Pachamama? ¡Regístrate ahora y comienza tu viaje para descubrir las maravillas que nuestro lugar tiene para ofrecer!</p>
                    <button class="hidden" id="register">Registrarse</button>
                </div>
            </div>
        </div>
    </div>

    <script src="./js.js"></script>
</body>

<!-- Estilos  (Cuando es PHP no reconoce la eiqueta ./estilos.css por eso se añade dentro del archivo principal)-->

<style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap');

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Montserrat', sans-serif;
    }

    body {
        background-color: rgba(201, 214, 255, 0.7);
        background: linear-gradient(#e2e2e2, #57734a);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        height: 100vh;
    }

    .container {
        /*background-color: #ecb7a5;*/
        background-color: #b8e3a9;
        border-radius: 30px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.35);
        position: relative;
        overflow: hidden;
        width: 768px;
        max-width: 100%;
        min-height: 560px;
    }

    .container p {
        font-size: 14px;
        line-height: 20px;
        letter-spacing: 0.3px;
        margin: 20px 0;
    }

    .container span {
        font-size: 12px;
    }

    .container a {
        color: #333;
        font-size: 13px;
        text-decoration: none;
        margin: 15px 0 10px;
    }

    .container button {
        /*background-color: #b23425;*/
        background-color: #45a125;
        color: #fff;
        font-size: 12px;
        padding: 10px 45px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin-top: 10px;
        cursor: pointer;
    }

    .container button.hidden {
        background-color: transparent;
        border-color: #fff;
    }

    .container form {
        /*background-color: #ecb7a5;*/
        background-color: #b8e3a9;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        padding: 0 40px;
        height: 100%;
    }

    .container input {
        background-color: #eee;
        border: none;
        margin: 8px 0;
        padding: 10px 15px;
        font-size: 13px;
        border-radius: 8px;
        width: 100%;
        outline: none;
    }

    .form-container {
        position: absolute;
        top: 0;
        height: 100%;
        transition: all 0.6s ease-in-out;
    }

    .sign-in {
        left: 0;
        width: 50%;
        z-index: 2;
    }

    .container.active .sign-in {
        transform: translateX(100%);
    }

    .sign-up {
        left: 0;
        width: 50%;
        opacity: 0;
        z-index: 1;
    }

    .container.active .sign-up {
        transform: translateX(100%);
        opacity: 1;
        z-index: 5;
        animation: move 0.6s;
    }

    @keyframes move {

        0%,
        49.99% {
            opacity: 0;
            z-index: 1;
        }

        50%,
        100% {
            opacity: 1;
            z-index: 5;
        }
    }

    .social-icons {
        margin: 20px 0;
    }

    .social-icons a {
        border: 1px solid #2b2929;
        border-radius: 20%;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        margin: 0 3px;
        width: 40px;
        height: 40px;
    }

    .toggle-container {
        position: absolute;
        top: 0;
        left: 50%;
        width: 50%;
        height: 100%;
        overflow: hidden;
        transition: all 0.6s ease-in-out;
        border-radius: 150px 0 0 100px;
        z-index: 1000;
    }

    .container.active .toggle-container {
        transform: translateX(-100%);
        border-radius: 0 150px 100px 0;
    }

    .toggle {
        background-color: #cc4027;
        height: 100%;
        /*background: linear-gradient(to right, #e95a85d7, #cc4027);*/
        background: linear-gradient(to right, #659348d7, #28790c);
        /*
    back #2d6d23
    */

        color: #fff;
        position: relative;
        left: -100%;
        height: 100%;
        width: 200%;
        transform: translateX(0);
        transition: all 0.6s ease-in-out;
    }

    .container.active .toggle {
        transform: translateX(50%);
    }

    .toggle-panel {
        position: absolute;
        width: 50%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        padding: 0 30px;
        text-align: center;
        top: 0;
        transform: translateX(0);
        transition: all 0.6s ease-in-out;
    }

    .toggle-left {
        transform: translateX(-200%);
    }

    .container.active .toggle-left {
        transform: translateX(0);
    }

    .toggle-right {
        right: 0;
        transform: translateX(0);
    }

    .container.active .toggle-right {
        transform: translateX(200%);
    }
</style>

</html>