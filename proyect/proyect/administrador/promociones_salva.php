<?php
require "funciones/conecta.php";
$con = conecta();

$nombre    = $con->real_escape_string($_POST['nombre']);
$codigo    = $con->real_escape_string($_POST['codigo']);
$descuento = intval($_POST['descuento']);

$archivo_origen = $_FILES['archivo']['tmp_name'];
$archivo_nombre = time() . "_" . $_FILES['archivo']['name'];
copy($archivo_origen, "archivos/$archivo_nombre");

$sql = "INSERT INTO promociones (nombre, codigo, descuento, archivo) VALUES ('$nombre', '$codigo', $descuento, '$archivo_nombre')";
$con->query($sql);

header("Location: promociones_lista.php");
exit();
?>