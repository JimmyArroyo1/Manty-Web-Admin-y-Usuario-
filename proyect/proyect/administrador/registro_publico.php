<?php
// Iniciamos sesión por si acaso, pero NO bloqueamos al usuario si está vacía
session_start();
require_dirname(__DIR__) . 'funciones/conecta.php';
$con = conecta();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Nueva Cuenta</title>
    <script src="js/jquery-3.3.1.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        input[type="text"], input[type="email"], input[type="password"], input[type="file"], select { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        input[type="button"] { width: 100%; background-color: #28a745; color: white; padding: 12px; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer; transition: background 0.3s; margin-top: 10px; }
        input[type="button"]:hover { background-color: #218838; }
        .btn-regresar { display: block; text-align: center; margin-top: 15px; color: #007bff; text-decoration: none; font-size: 14px; }
        #mensaje { display: none; padding: 10px; margin-top: 15px; border-radius: 5px; font-weight: bold; text-align: center; background-color: #f8d7da; color: #721c24; }
    </style>
    <script>
        function registrarUsuario() {
            var nombre    = $("#nombre").val().trim();
            var apellidos = $("#apellidos").val().trim();
            var correo    = $("#correo").val().trim();
            var pass      = $("#pass").val().trim();
            var rol       = $("#rol").val();
            var archivo   = $("#archivo").val();

            if (nombre === "" || apellidos === "" || correo === "" || pass === "" || rol === "" || archivo === "") {
                $("#mensaje").html("Todos los campos son obligatorios").fadeIn();
                setTimeout(function() { $("#mensaje").fadeOut(); }, 4000);
                return;
            }

            // Validación AJAX previa para no registrar correos repetidos
            $.ajax({
                url: 'empleados_verificar_correo.php', 
                type: 'POST',
                data: { correo: correo },
                success: function(res) {
                    if (res.trim() === "existe") {
                        $("#mensaje").html("El correo electrónico ya está registrado").fadeIn();
                        setTimeout(function() { $("#mensaje").fadeOut(); }, 4000);
                    } else {
                        document.FormRegistro.submit();
                    }
                }
            });
        }
    </script>
</head>
<body>

<div class="form-container">
    <h2>Registro de Usuario</h2>
    <form name="FormRegistro" method="POST" action="empleados_salva.php" enctype="multipart/form-data">
        <input type="text" id="nombre" name="nombre" placeholder="Nombre(s)">
        <input type="text" id="apellidos" name="apellidos" placeholder="Apellidos">
        <input type="email" id="correo" name="correo" placeholder="Correo electrónico">
        <input type="password" id="pass" name="pass" placeholder="Contraseña">
        
        <select id="rol" name="rol">
            <option value="">Selecciona un Rol</option>
            <option value="2">Empleado</option>
            <option value="1">Administrador</option>
        </select>
        
        <label style="font-size: 12px; color: #666; display:block; margin-top:5px;">Foto de perfil:</label>
        <input type="file" id="archivo" name="archivo" accept="image/*">

        <input type="button" value="Registrar Cuenta" onclick="registrarUsuario();">
    </form>
    
    <div id="mensaje"></div>
    <a href="index.php" class="btn-regresar">🡴 Volver al Inicio de Sesión</a>
</div>

</body>
</html>