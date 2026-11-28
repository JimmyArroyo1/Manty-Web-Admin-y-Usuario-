<?php
session_start();
require "administrador/funciones/conecta.php";
$con = conecta();

if (!isset($_SESSION['cliente_id'])) {
    echo "error_sesion";
    exit();
}

$id_detalle = isset($_POST['id_detalle']) ? intval($_POST['id_detalle']) : 0;

if ($id_detalle > 0) {
    // CORRECCIÓN: Borrado apuntando a tu tabla real pedidos_productos
    $sql = "DELETE FROM pedidos_productos WHERE id = $id_detalle";
    
    if ($con->query($sql)) {
        echo "ok";
    } else {
        echo "error_sql";
    }
} else {
    echo "error_id";
}
?>