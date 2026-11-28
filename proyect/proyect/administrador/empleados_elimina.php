<?php
require "funciones/conecta.php";
$con = conecta();

$id = $_REQUEST['id'];

//$sql = "DELETE FROM empleados WHERE id = $id"; //Elimina el registro en la BD
$sql = "UPDATE employer
        SET eliminado = 1
        WHERE id = $id";
$res = $con->query($sql);

header("Location: empleados_lista.php");

?>