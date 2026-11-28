<?php
session_start();
if (!isset($_SESSION['nombreUser']) || empty($_SESSION['nombreUser'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Manty Admin - Alta de Cliente</title>
    <script src="js/jquery-3.3.1.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; margin: 0; }
        .form-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 450px; margin: 40px auto; }
        input[type="text"], input[type="email"], input[type="password"] { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        input[type="button"] { width: 100%; background-color: #28a745; color: white; padding: 12px; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer; }
        #mensaje { display: none; padding: 10px; margin-top: 15px; border-radius: 5px; font-weight: bold; text-align: center; background-color: #f8d7da; color: #721c24; }
    </style>
    <script>
        var correoValido = false;

        function verificarCorreo() {
            var correo = $("#correo").val().trim();
            if(correo === "") return;

            $.ajax({
                url: 'clientes_verificar_correo.php',
                type: 'POST',
                data: { correo: correo },
                success: function(res) {
                    if(res.trim() === "existe") {
                        $("#error-correo").html("Este correo ya pertenece a un cliente.").show();
                        correoValido = false;
                    } else {
                        $("#error-correo").hide();
                        correoValido = true;
                    }
                }
            });
        }

        function guardarCliente() {
            var nombre    = $("#nombre").val().trim();
            var apellidos = $("#apellidos").val().trim();
            var correo    = $("#correo").val().trim();
            var pass      = $("#pass").val().trim();
            var telefono  = $("#telefono").val().trim();

            // REQUERIMIENTO: Todos los campos obligatorios en el Alta
            if (nombre === "" || apellidos === "" || correo === "" || pass === "" || telefono === "") {
                $("#mensaje").html("Todos los campos son obligatorios").fadeIn();
                setTimeout(function() { $("#mensaje").fadeOut(); }, 4000);
                return;
            }

            if(!correoValido) {
                $("#mensaje").html("Corrige el correo duplicado antes de continuar").fadeIn();
                setTimeout(function() { $("#mensaje").fadeOut(); }, 4000);
                return;
            }

            document.FormCliente.submit();
        }
    </script>
</head>
<body>
    <?php include("menu.php"); ?>
    <div class="form-container">
        <h2>Alta de Nuevo Cliente</h2>
        <form name="FormCliente" method="POST" action="clientes_salva.php">
            <input type="text" id="nombre" name="nombre" placeholder="Nombre(s)">
            <input type="text" id="apellidos" name="apellidos" placeholder="Apellidos">
            
            <input type="email" id="correo" name="correo" placeholder="Correo electrónico" onblur="verificarCorreo();">
            <div id="error-correo" style="color:#e74c3c; font-size:12px; font-weight:bold;"></div>

            <input type="password" id="pass" name="pass" placeholder="Contraseña de acceso">
            <input type="text" id="telefono" name="telefono" placeholder="Número de Teléfono / Celular">

            <input type="button" value="Guardar Cliente" onclick="guardarCliente();">
        </form>
        <div id="mensaje"></div>
    </div>
</body>
</html>