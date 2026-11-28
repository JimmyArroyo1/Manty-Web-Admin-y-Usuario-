<?php
// Proyecto/administrador/empleados_editar.php
session_start();

// REQUERIMIENTO 2: Validación de sesión obligatoria
if (!isset($_SESSION['nombreUser']) || empty($_SESSION['nombreUser'])) {
    header("Location: index.php");
    exit();
}

require "funciones/conecta.php";
$con = conecta();
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: empleados_lista.php");
    exit();
}
$id = intval($_GET['id']);

$sql = "SELECT * FROM employer WHERE eliminado = 0 AND id = $id";
$res = $con->query($sql);
if ($res->num_rows == 0) { header("Location: empleados_lista.php"); exit(); }

$row       = $res->fetch_array();
$nombre    = $row["nombre"];
$apellidos = $row["apellidos"];
$correo    = $row["correo"];
$rol_num   = $row["rol"]; 
$archivo   = $row["archivo"];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Edición de Empleados</title>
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
        .info-archivo { font-size: 12px; color: #666; margin-top: -5px; margin-bottom: 10px; }
    </style>
    <script>
        var correoExiste = false;
        var correoOriginal = "<?php echo $correo; ?>";

        function revisarCorreo() {
            var correoInput = $("#correo").val().trim();
            if (correoInput === "" || correoInput === correoOriginal) { $("#error-correo").fadeOut(); correoExiste = false; return; }
            $.ajax({
                url: 'empleados_verifica_correo.php',
                type: 'POST',
                data: { correo: correoInput },
                dataType: 'text', 
                success: function(respuesta) {
                    if (respuesta.indexOf("existe") !== -1) {
                        correoExiste = true;
                        $("#error-correo").html("El correo " + correoInput + " ya existe.").fadeIn();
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
            var rol       = $("#rol").val();
            
            // REQUERIMIENTO 3: Todos los campos obligatorios llenos (MENOS password y MENOS archivo de foto)
            if (nombre == "" || apellidos == "" || correo == "" || rol == "0" || rol == null) {
                $("#mensaje").html("Faltan campos por llenar").fadeIn();
                setTimeout(function() { $("#mensaje").fadeOut(); }, 5000);
                return false; 
            }

            if (correoExiste === true) {
                $("#mensaje").html("El correo ingresado ya pertenece a otro registro.").fadeIn();
                setTimeout(function() { $("#mensaje").fadeOut(); }, 5000);
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
<div class="form-container">
    <h2>Edición de empleados</h2>
    <form name="Formulario1" method="post" action="empleados_actualiza.php" enctype="multipart/form-data" onsubmit="return validar();">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <input type="text" id="nombre" name="nombre" placeholder="Nombre(s)" value="<?php echo htmlspecialchars($nombre); ?>">
        <input type="text" id="apellidos" name="apellidos" placeholder="Apellidos" value="<?php echo htmlspecialchars($apellidos); ?>">
        <input type="email" id="correo" name="correo" placeholder="Correo electrónico" value="<?php echo htmlspecialchars($correo); ?>" onblur="revisarCorreo();">
        <div id="error-correo" class="msg-correo-error"></div>
        <input type="password" id="pass" name="pass" placeholder="Nueva Contraseña (Dejar en blanco para conservar)">
        
        <select id="rol" name="rol">
            <option value="1" <?php echo ($rol_num == 1) ? 'selected' : ''; ?>>Administrador</option>
            <option value="2" <?php echo ($rol_num == 2) ? 'selected' : ''; ?>>Empleado</option>
        </select>

        <label style="font-size: 12px; color: #666; display: block; margin-top: 10px;">Cambiar foto de perfil (Opcional):</label>
        <input type="file" id="archivo" name="archivo" accept="image/*">
        <?php if(!empty($archivo)): ?>
            <div class="info-archivo">Foto actual: <strong><?php echo htmlspecialchars($archivo); ?></strong></div>
        <?php endif; ?>

        <input type="submit" value="Salvar">
    </form>
    <div id="mensaje"></div>
    <a href="empleados_lista.php" class="lnk-regresar">Regresar</a>
</div>
</body>
</html>