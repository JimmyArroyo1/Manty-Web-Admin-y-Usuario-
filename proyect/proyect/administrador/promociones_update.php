<?php
require "funciones/conecta.php";
$con = conecta();

$id        = intval($_POST['id']);
$nombre    = $con->real_escape_string($_POST['nombre']);
$codigo    = $con->real_escape_string($_POST['codigo']);
$descuento = intval($_POST['descuento']);

$sql = "UPDATE promociones SET nombre='$nombre', codigo='$codigo', descuento=$descuento WHERE id=$id";
$con->query($sql);

if($_FILES['archivo']['name'] != "") {
    $archivo_origen = $_FILES['archivo']['tmp_name'];
    $archivo_nombre = time() . "_" . $_FILES['archivo']['name'];
    copy($archivo_origen, "archivos/$archivo_nombre");
    $con->query("UPDATE promociones SET archivo='$archivo_nombre' WHERE id=$id");
}

header("Location: promociones_lista.php");
exit();
?>