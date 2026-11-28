<?php
// Proyecto/administrador/empleados_salva.php
require "funciones/conecta.php";
$con = conecta();

$nombre    = $con->real_escape_string($_POST['nombre']);
$apellidos = $con->real_escape_string($_POST['apellidos']);
$correo    = $con->real_escape_string($_POST['correo']);
$rol       = intval($_POST['rol']);
$pass_encriptada = md5($_POST['pass']);

$archivo_encriptado = "";

// REQUERIMIENTO 2: Subir la imagen a la carpeta correspondiente con nombre encriptado
if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] === UPLOAD_ERR_OK) {
    $ext = pathinfo($_FILES['archivo']['name'], PATHINFO_EXTENSION); // Obtener extensión (.jpg, .png)
    
    // Generar un nombre único encriptado en MD5
    $archivo_encriptado = md5(time() . $_FILES['archivo']['name']) . "." . $ext;
    
    // Subir a la carpeta 'archivos'
    move_uploaded_file($_FILES['archivo']['tmp_name'], "archivos/" . $archivo_encriptado);
}

$sql = "INSERT INTO employer (nombre, apellidos, correo, pass, rol, archivo, eliminado) 
        VALUES ('$nombre', '$apellidos', '$correo', '$pass_encriptada', $rol, '$archivo_encriptado', 0)";
$res = $con->query($sql);

header("Location: empleados_lista.php");
exit();
?>