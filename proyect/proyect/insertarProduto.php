<?php
session_start();
require "administrador/funciones/conecta.php";
$con = conecta();

// Si no hay sesión de cliente, ignorar la petición en silencio
if (!isset($_SESSION['cliente_id'])) {
    exit();
}

$id_cliente  = $_SESSION['cliente_id'];
$id_producto = isset($_POST['id_producto']) ? intval($_POST['id_producto']) : 0;
$cantidad    = isset($_POST['cantidad']) ? intval($_POST['cantidad']) : 1;

if ($id_producto <= 0 || $cantidad <= 0) {
    exit();
}

// 1. Conseguir el precio actual del producto y verificar stock
$res_prod = $con->query("SELECT precio, stock FROM productos WHERE id = $id_producto AND eliminado = 0");
if ($res_prod->num_rows == 0) { exit(); }
$prod = $res_prod->fetch_array();
$precio = $prod['precio'];

// 2. Buscar si el cliente ya tiene un pedido "abierto" (Status = 0)
// Ajustado estrictamente a tus columnas: id, id_cliente, fecha, status
$res_pedido = $con->query("SELECT id FROM pedidos WHERE id_cliente = $id_cliente AND status = 0 LIMIT 1");

if ($res_pedido->num_rows > 0) {
    $pedido = $res_pedido->fetch_array();
    $id_pedido = $pedido['id'];
} else {
    // Si no tiene pedido abierto, se crea uno nuevo
    $con->query("INSERT INTO pedidos (id_cliente, fecha, status) VALUES ($id_cliente, NOW(), 0)");
    $id_pedido = $con->insert_id;
}

// 3. Insertar o actualizar el producto en el carrito (tabla: pedidos_productos)
// Ajustado estrictamente a tus columnas: id, id_pedido, id_producto, cantidad, precio
$res_det = $con->query("SELECT id, cantidad FROM pedidos_productos WHERE id_pedido = $id_pedido AND id_producto = $id_producto LIMIT 1");

if ($res_det->num_rows > 0) {
    $detalle = $res_det->fetch_array();
    $nueva_cantidad = $detalle['cantidad'] + $cantidad;
    
    // Evitar que exceda el stock real
    if ($nueva_cantidad > $prod['stock']) { $nueva_cantidad = $prod['stock']; }
    
    $con->query("UPDATE pedidos_productos SET cantidad = $nueva_cantidad WHERE id = " . $detalle['id']);
} else {
    // Si no existía en el carrito, se añade
    if ($cantidad > $prod['stock']) { $cantidad = $prod['stock']; }
    $con->query("INSERT INTO pedidos_productos (id_pedido, id_producto, cantidad, precio) VALUES ($id_pedido, $id_producto, $cantidad, '$precio')");
}
?>