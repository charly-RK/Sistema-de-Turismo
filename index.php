<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="./estilos.css">
    <title>Turismo - Iniciar Sesion</title>
</head>

<body>

    <div class="container" id="container">
        <div class="form-container sign-up">
            <form action="registro.php" method="POST">
                <h1>Registrate</h1>
                <span>Anade un usuario, nombre, apellido y tu correo electronico para registrarte.</span>
                <input type="text" placeholder="Usuario" name="usuario" required>
                <input type="text" placeholder="Nombre" name="nombre" required>
                <input type="text" placeholder="Apellido" name="apellido" required>
                <input type="email" placeholder="Correo" name="correo" required>
                <input type="password" placeholder="Contrasena" name="contrasena" required>

                <?php
                if (isset($_GET['message1']) && !empty($_GET['message1'])) {
                    echo '<p class="message1" id="message1">' . htmlspecialchars($_GET['message1'], ENT_QUOTES, 'UTF-8') . '</p>';
                }
                ?>

                <button type="submit">Registrarse</button>
            </form>
        </div>

        <div class="form-container sign-in">
            <form action="login.php" method="POST">
                <h1>Iniciar Sesion</h1>
                <span>Usa tu Usuario y Contrasena</span>
                <input type="text" placeholder="Usuario" name="username" required>
                <input type="password" placeholder="Contrasena" name="password" required>

                <?php
                if (isset($_GET['message']) && !empty($_GET['message'])) {
                    echo '<p class="message" id="message">' . htmlspecialchars($_GET['message'], ENT_QUOTES, 'UTF-8') . '</p>';
                }
                if (isset($_GET['message2']) && !empty($_GET['message2'])) {
                    echo '<p class="message2" id="message2">' . htmlspecialchars($_GET['message2'], ENT_QUOTES, 'UTF-8') . '</p>';
                }
                ?>
                <button type="submit">Iniciar Sesion</button>
            </form>
        </div>

        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h1>Iniciar Sesion</h1>
                    <p>Ya tienes una cuenta? Ingresa ahora para seguir descubriendo los tesoros de nuestro destino turistico</p>
                    <button class="hidden" id="login">Iniciar Sesion</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Bienvenido a Manos de la Pachamama!</h1>
                    <p>Eres nuevo en Manos de la Pachamama? Registrate ahora y comienza tu viaje para descubrir las maravillas que nuestro lugar tiene para ofrecer!</p>
                    <button class="hidden" id="register">Registrarse</button>
                </div>
            </div>
        </div>
    </div>

    <script src="./js.js"></script>
</body>
</html>
