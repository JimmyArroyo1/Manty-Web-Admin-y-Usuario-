<?php
require "funciones/conecta.php";
$con = conecta();

$id     = intval($_POST['id']);
$codigo = $con->real_escape_string($_POST['codigo']);
$nombre = $con->real_escape_string($_POST['nombre']);
$desc   = $con->real_escape_string($_POST['descripcion']);
$costo  = floatval($_POST['costo']);
$precio = floatval($_POST['precio']);
$stock  = intval($_POST['stock']);

$sql = "UPDATE productos SET codigo='$codigo', nombre='$nombre', descripcion='$desc', costo=$costo, precio=$precio, stock=$stock WHERE id=$id";
$con->query($sql);

// Modificación de imagen opcional
if($_FILES['archivo']['name'] != "") {
    $archivo_origen = $_FILES['archivo']['tmp_name'];
    $archivo_nombre = time() . "_" . $_FILES['archivo']['name'];
    copy($archivo_origen, "archivos/$archivo_nombre");
    
    $con->query("UPDATE productos SET archivo='$archivo_nombre' WHERE id=$id");
}

header("Location: productos_lista.php");
exit();
?>