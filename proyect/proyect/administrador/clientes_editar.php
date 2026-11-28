<?php
session_start();
if (!isset($_SESSION['nombreUser']) || empty($_SESSION['nombreUser'])) {
    header("Location: index.php");
    exit();
}
require "funciones/conecta.php";
$con = conecta();
$id = intval($_GET['id']);
$res = $con->query("SELECT * FROM clientes WHERE id = $id AND eliminado = 0");
if($res->num_rows == 0) { header("Location: clientes_lista.php"); exit(); }
$c = $res->fetch_array();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Manty Admin - Editar Cliente</title>
    <script src="js/jquery-3.3.1.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; margin: 0; }
        .form-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 450px; margin: 40px auto; }
        input[type="text"], input[type="email"], input[type="password"] { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        input[type="button"] { width: 100%; background-color: #ff9800; color: white; padding: 12px; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer; }
        #mensaje { display: none; padding: 10px; margin-top: 15px; border-radius: 5px; font-weight: bold; text-align: center; background-color: #f8d7da; color: #721c24; }
    </style>
    <script>
        var correoValido = true;

        function verificarCorreo() {
            var correo = $("#correo").val().trim();
            var id = $("#id").val();
            $.ajax({
                url: 'clientes_verificar_correo.php',
                type: 'POST',
                data: { correo: correo, id: id },
                success: function(res) {
                    if(res.trim() === "existe") {
                        $("#error-correo").html("Este correo ya está en uso por otro cliente.").show();
                        correoValido = false;
                    } else {
                        $("#error-correo").hide();
                        correoValido = true;
                    }
                }
            });
        }

        function actualizarCliente() {
            var nombre    = $("#nombre").val().trim();
            var apellidos = $("#apellidos").val().trim();
            var correo    = $("#correo").val().trim();
            var telefono  = $("#telefono").val().trim();

            // REQUERIMIENTO: Nombre, Correo y Teléfono obligatorios. Contraseña es opcional.
            if (nombre === "" || apellidos === "" || correo === "" || telefono === "") {
                $("#mensaje").html("Faltan campos obligatorios textuales.").fadeIn();
                setTimeout(function() { $("#mensaje").fadeOut(); }, 4000);
                return;
            }

            if(!correoValido) return;
            document.FormCliente.submit();
        }
    </script>
</head>
<body>
    <?php include("menu.php"); ?>
    <div class="form-container">
        <h2>Editar Información de Cliente</h2>
        <form name="FormCliente" method="POST" action="clientes_update.php">
            <input type="hidden" id="id" name="id" value="<?php echo $c['id']; ?>">
            
            <label>Nombre(s):</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($c['nombre']); ?>">
            
            <label>Apellidos:</label>
            <input type="text" id="apellidos" name="apellidos" value="<?php echo htmlspecialchars($c['apellidos']); ?>">
            
            <label>Correo electrónico:</label>
            <input type="email" id="correo" name="correo" value="<?php echo htmlspecialchars($c['correo']); ?>" onblur="verificarCorreo();">
            <div id="error-correo" style="color:red; font-size:12px;"></div>
            
            <label>Nueva Contraseña (Dejar en blanco para no cambiar):</label>
            <input type="password" id="pass" name="pass" placeholder="••••••••">
            
            <label>Teléfono:</label>
            <input type="text" id="telefono" name="telefono" value="<?php echo htmlspecialchars($c['telefono']); ?>">

            <input type="button" value="Actualizar Datos" onclick="actualizarCliente();">
        </form>
        <div id="mensaje"></div>
    </div>
</body>
</html>