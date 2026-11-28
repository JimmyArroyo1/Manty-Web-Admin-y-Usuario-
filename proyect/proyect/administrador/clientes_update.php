<?php
require "funciones/conecta.php";
$con = conecta();

$id        = intval($_POST['id']);
$nombre    = $con->real_escape_string($_POST['nombre']);
$apellidos = $con->real_escape_string($_POST['apellidos']);
$correo    = $con->real_escape_string($_POST['correo']);
$telefono  = $con->real_escape_string($_POST['telefono']);

$sql = "UPDATE clientes SET nombre='$nombre', apellidos='$apellidos', correo='$correo', telefono='$telefono' WHERE id=$id";
$con->query($sql);

// REQUERIMIENTO: Si el usuario escribió algo en el campo pass, se actualiza encriptado
if(isset($_POST['pass']) && $_POST['pass'] !== "") {
    $nueva_pass = md5($_POST['pass']);
    $con->query("UPDATE clientes SET pass='$nueva_pass' WHERE id=$id");
}

header("Location: clientes_lista.php");
exit();
?>