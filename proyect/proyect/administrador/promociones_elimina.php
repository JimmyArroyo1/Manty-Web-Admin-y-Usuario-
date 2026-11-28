<?php
require "funciones/conecta.php";
$con = conecta();
$id = intval($_POST['id']);

$sql = "UPDATE promociones SET eliminado = 1 WHERE id = $id";
if($con->query($sql)) {
    echo "ok";
} else {
    echo "error";
}
exit();
?>