<?php
// Proyecto/administrador/empleados_actualiza.php
require "funciones/conecta.php";
$con = conecta();

$id        = intval($_POST['id']);
$nombre    = $con->real_escape_string($_POST['nombre']);
$apellidos = $con->real_escape_string($_POST['apellidos']);
$correo    = $con->real_escape_string($_POST['correo']);
$rol       = intval($_POST['rol']);
$pass      = $_POST['pass'];

$sql = "UPDATE employer SET nombre='$nombre', apellidos='$apellidos', correo='$correo', rol=$rol";

if (!empty($pass)) {
    $pass_encriptada = md5($pass);
    $sql .= ", pass='$pass_encriptada'";
}

// REQUERIMIENTO 4: Solo si se selecciona una foto se procesa, se encripta y se añade al query de actualización
if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] === UPLOAD_ERR_OK) {
    $ext = pathinfo($_FILES['archivo']['name'], PATHINFO_EXTENSION);
    $archivo_encriptado = md5(time() . $_FILES['archivo']['name']) . "." . $ext;
    
    if (move_uploaded_file($_FILES['archivo']['tmp_name'], "archivos/" . $archivo_encriptado)) {
        $sql .= ", archivo='$archivo_encriptado'";
    }
}

$sql .= " WHERE id = $id";
$res = $con->query($sql);

header("Location: empleados_lista.php");
exit();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alta de Empleados</title>
    <script src="js/jquery-3.3.1.min.js"></script>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; padding: 40px; }
        .form-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        
        input[type="text"], input[type="email"], input[type="password"], select, input[type="file"] {
            width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;
        }
        
        input[type="submit"] {
            width: 100%; background-color: #28a745; color: white; border: none; padding: 12px; border-radius: 5px; cursor: pointer; font-size: 16px; transition: 0.3s;
        }
        
        input[type="submit"]:hover { background-color: #218838; }
        
        .btn-regresar { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #007bff; font-size: 14px; }

        /* Contenedor de mensajes (Requerimiento 2) */
        #mensaje {
            display: none; height: 20px; text-align: center; font-weight: bold; margin-bottom: 15px; padding: 10px; border-radius: 5px;
        }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>

    <script>
        function validar() {
            // Obtenemos los valores de todos los campos
            var nombre    = $("#nombre").val();
            var apellidos = $("#apellidos").val();
            var correo    = $("#correo").val();
            var pass      = $("#pass").val();
            var rol       = $("#rol").val();
            var archivo   = $("#archivo").val();

            // Requerimiento 1: Validar que TODOS los campos estén llenos o seleccionados
            if (nombre == "" || apellidos == "" || correo == "" || pass == "" || rol == "0" || archivo == "") {
                // Requerimiento 2: Mostrar mensaje en el contenedor div
                $("#mensaje").addClass("error").html("Faltan campos por llenar").fadeIn();
                
                // Ocultar el mensaje después de 3 segundos
                setTimeout(function() {
                    $("#mensaje").fadeOut();
                }, 3000);
                
                return false; // Evita que se envíe el formulario
            }

            // Si todo está bien, se envía al script PHP (Requerimiento 3)
            document.Formulario1.submit();
        }
    </script>
</head>
<body>

<div class="form-container">
    <h2>Nuevo Empleado</h2>
    
    <div id="mensaje"></div>

    <form name="Formulario1" method="post" action="empleados_editar.php" enctype="multipart/form-data">
        <input type="text" id="nombre" name="nombre" placeholder="Nombre(s)">
        <input type="text" id="apellidos" name="apellidos" placeholder="Apellidos">
        <input type="email" id="correo" name="correo" placeholder="Correo electrónico">
        <input type="password" id="pass" name="pass" placeholder="Contraseña">
        
        <select id="rol" name="rol">
            <option value="0" selected disabled>Selecciona un Rol</option>
            <option value="1">Administrador</option>
            <option value="2">Empleado</option>
        </select>

        <label style="font-size: 12px; color: #666;">Foto de perfil:</label>
        <input type="file" id="archivo" name="archivo" accept="image/*">

        <br><br>
        <input onclick="validar(); return false;" type="submit" value="Registrar Empleado">
        
        <a href="empleados_lista.php" class="btn-regresar">Ir al listado</a>
    </form>
</div>

</body>
</html>
