<?php
session_start();

// REQUERIMIENTO 2: Validación de sesión obligatoria
if (!isset($_SESSION['nombreUser']) || empty($_SESSION['nombreUser'])) {
    header("Location: index.php");
    exit();
}

require "funciones/conecta.php";
$con = conecta();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alta de Empleados</title>
    <script src="js/jquery-3.3.1.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; display: flex; justify-content: center; padding: 40px; }
        .form-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 420px; position: relative; }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        input[type="text"], input[type="email"], input[type="password"], select, input[type="file"] { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        input[type="submit"] { width: 100%; background-color: #28a745; color: white; padding: 12px; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer; transition: background 0.3s; margin-top: 10px; }
        input[type="submit"]:hover { background-color: #218838; }
        #mensaje { display: none; padding: 10px; margin-top: 15px; border-radius: 5px; font-weight: bold; text-align: center; background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .msg-correo-error { color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 8px; font-size: 13px; font-weight: bold; margin-top: 5px; margin-bottom: 10px; display: none; border-radius: 4px; }
        .lnk-regresar { display: block; text-align: center; margin-top: 15px; color: #007bff; text-decoration: none; font-weight: bold; font-size: 14px; }
        .lnk-regresar:hover { text-decoration: underline; }
    </style>
    <script>
        var correoExiste = false;

        function revisarCorreo() {
            var correo = $("#correo").val().trim();
            if (correo === "") { $("#error-correo").fadeOut(); return; }
            $.ajax({
                url: 'empleados_verifica_correo.php',
                type: 'POST',
                data: { correo: correo },
                dataType: 'text', 
                success: function(respuesta) {
                    if (respuesta.indexOf("existe") !== -1) {
                        correoExiste = true;
                        $("#error-correo").html("El correo " + correo + " ya existe.").fadeIn();
                        setTimeout(function() { $("#error-correo").fadeOut(); }, 5000);
                    } else {
                        correoExiste = false;
                        $("#error-correo").fadeOut();
                    }
                }
            });
        }

        function validar() {
            var nombre    = $("#nombre").val().trim();
            var apellidos = $("#apellidos").val().trim();
            var correo    = $("#correo").val().trim();
            var pass      = $("#pass").val().trim();
            var rol       = $("#rol").val();
            var archivo   = $("#archivo").val(); // Campo de la foto

            // REQUERIMIENTO 1: Validar que todos los campos (INCLUIDO EL ARCHIVO DE FOTO) estén llenos
            if (nombre == "" || apellidos == "" || correo == "" || pass == "" || rol == "0" || rol == null || archivo == "") {
                $("#mensaje").html("Faltan campos por llenar (La foto es obligatoria)").fadeIn();
                setTimeout(function() { $("#mensaje").fadeOut(); }, 5000);
                return false; 
            }

            if (correoExiste === true) {
                $("#mensaje").html("El correo ya existe en la base de datos. Modifíquelo.").fadeIn();
                setTimeout(function() { $("#mensaje").fadeOut(); }, 5000);
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
<div class="form-container">
    <h2>Alta de Empleados</h2>
    <form name="Formulario1" method="post" action="empleados_salva.php" enctype="multipart/form-data" onsubmit="return validar();">
        <input type="text" id="nombre" name="nombre" placeholder="Nombre(s)">
        <input type="text" id="apellidos" name="apellidos" placeholder="Apellidos">
        <input type="email" id="correo" name="correo" placeholder="Correo electrónico" onblur="revisarCorreo();">
        <div id="error-correo" class="msg-correo-error"></div>
        <input type="password" id="pass" name="pass" placeholder="Contraseña">
        <select id="rol" name="rol">
            <option value="0" selected disabled>Selecciona un Rol</option>
            <option value="1">Administrador</option>
            <option value="2">Empleado</option>
        </select>
        <label style="font-size: 12px; color: #666; display: block; margin-top: 10px;">Foto de perfil (Obligatoria):</label>
        <input type="file" id="archivo" name="archivo" accept="image/*">
        <input type="submit" value="Salvar">
    </form>
    <div id="mensaje"></div>
    <a href="empleados_lista.php" class="lnk-regresar">Regresar al listado</a>
</div>
</body>
</html>