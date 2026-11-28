<?php
require "funciones/conecta.php";
$con = conecta();

$correo = $con->real_escape_string(trim($_POST['correo']));
$id = isset($_POST['id']) ? intval($_POST['id']) : 0;

$sql = "SELECT id FROM clientes WHERE correo = '$correo' AND eliminado = 0";
if($id > 0) {
    $sql .= " AND id != $id";
}

$res = $con->query($sql);
if($res && $res->num_rows > 0) {
    echo "existe";
} else {
    echo "no_existe";
}
exit();
?>