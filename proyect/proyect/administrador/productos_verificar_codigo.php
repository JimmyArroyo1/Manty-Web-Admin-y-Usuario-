<?php
require "funciones/conecta.php";
$con = conecta();

$codigo = $con->real_escape_string(trim($_POST['codigo']));
$id = isset($_POST['id']) ? intval($_POST['id']) : 0;

// Si se recibe ID, es una edición (excluye al propio producto de la búsqueda)
$sql = "SELECT id FROM productos WHERE codigo = '$codigo' AND eliminado = 0";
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