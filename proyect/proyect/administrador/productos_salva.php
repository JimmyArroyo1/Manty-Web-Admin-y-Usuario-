<?php
require "funciones/conecta.php";
$con = conecta();

$codigo = $con->real_escape_string($_POST['codigo']);
$nombre = $con->real_escape_string($_POST['nombre']);
$desc   = $con->real_escape_string($_POST['descripcion']);
$costo  = floatval($_POST['costo']);
$precio = floatval($_POST['precio']);
$stock  = intval($_POST['stock']);

// Procesamiento básico y mudanza del archivo binario
$archivo_origen = $_FILES['archivo']['tmp_name'];
$archivo_nombre = time() . "_" . $_FILES['archivo']['name'];
copy($archivo_origen, "archivos/$archivo_nombre");

$sql = "INSERT INTO productos (codigo, nombre, descripcion, costo, precio, stock, archivo) 
        VALUES ('$codigo', '$nombre', '$desc', $costo, $precio, $stock, '$archivo_nombre')";
$con->query($sql);

header("Location: productos_lista.php");
exit();
?>