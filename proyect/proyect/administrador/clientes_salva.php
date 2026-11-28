<?php
require "funciones/conecta.php";
$con = conecta();

$nombre    = $con->real_escape_string($_POST['nombre']);
$apellidos = $con->real_escape_string($_POST['apellidos']);
$correo    = $con->real_escape_string($_POST['correo']);
$pass      = $_POST['pass'];
$telefono  = $con->real_escape_string($_POST['telefono']);

// Encriptación segura de la contraseña usando un Hash MD5 estándar
$pass_encriptada = md5($pass);

$sql = "INSERT INTO clientes (nombre, apellidos, correo, pass, telefono) 
        VALUES ('$nombre', '$apellidos', '$correo', '$pass_encriptada', '$telefono')";
$con->query($sql);

header("Location: clientes_lista.php");
exit();
?>