    <?php
    session_start();
    require "funciones/conecta.php";
    $con = conecta();
    // REQUERIMIENTO 1: Si ya existe una sesión abierta, redirigir automáticamente a bienvenida.php
    if (isset($_SESSION['nombreUser']) && !empty($_SESSION['nombreUser'])) {
        header("Location: bienvenido.php");
        exit(); // Detiene la ejecución del script
    }
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Iniciar Sesión</title>
        <script src="js/jquery-3.3.1.min.js"></script>
        <style>
            body { font-family: Arial, sans-serif; background-color: #f4f4f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
            .login-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 360px; }
            h2 { text-align: center; color: #333; margin-bottom: 20px; }
            input[type="email"], input[type="password"] { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
            
            /* Botón Ingresar */
            input[type="button"] { width: 100%; background-color: #007bff; color: white; padding: 12px; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer; transition: background 0.3s; margin-top: 10px; }
            input[type="button"]:hover { background-color: #0056b3; }
            
            /* Contenedor de Mensajes de Error */
            #mensaje { display: none; padding: 10px; margin-top: 15px; border-radius: 5px; font-weight: bold; text-align: center; background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
            
            /* Botón de Registro */
            .btn-registro-login { display: block; text-align: center; background-color: #28a745; color: white; padding: 12px; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; text-decoration: none; margin-top: 15px; transition: background 0.3s; box-sizing: border-box; }
            .btn-registro-login:hover { background-color: #218838; }
            .separador { text-align: center; margin: 15px 0 5px 0; color: #777; font-size: 14px; }
        </style>
        <script>
            function validarLogin() {
                var correo = $("#correo").val().trim();
                var pass   = $("#pass").val().trim();

                if (correo === "" || pass === "") {
                    $("#mensaje").html("Faltan campos por llenar").fadeIn();
                    setTimeout(function() { $("#mensaje").fadeOut(); }, 5000);
                    return;
                }

                $.ajax({
                    url: 'valida_usuario.php',
                    type: 'POST',
                    data: { correo: correo, pass: pass },
                    dataType: 'text', 
                    success: function(respuesta) {
                        if (respuesta.trim() === "existe" || respuesta.indexOf("existe") !== -1) {
                            window.location.href = "bienvenido.php";
                        } else {
                            $("#mensaje").html("Usuario o contraseña incorrectos, o usuario inactivo").fadeIn();
                            setTimeout(function() { $("#mensaje").fadeOut(); }, 5000);
                        }
                    },
                    error: function() {
                        $("#mensaje").html("Error: No se pudo conectar con el servidor").fadeIn();
                        setTimeout(function() { $("#mensaje").fadeOut(); }, 5000);
                    }
                });
            }
        </script>
    </head>
    <body>

    <div class="login-container">
        <h2>Iniciar Sesión</h2>
        <form name="FormLogin" id="FormLogin" onsubmit="event.preventDefault(); validarLogin();">
            <input type="email" id="correo" name="correo" placeholder="Correo electrónico">
            <input type="password" id="pass" name="pass" placeholder="Contraseña">
            <input type="button" value="Ingresar" onclick="validarLogin();">
        </form>
        
        <div id="mensaje"></div>

        <div class="separador">¿No tienes una cuenta?</div>
        <a href="registro_publico.php" class="btn-registro-login">Registrarse / Crear Cuenta</a>
    </div>

    </body>
    </html>
