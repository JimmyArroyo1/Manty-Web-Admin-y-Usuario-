<?php
session_start();
if (!isset($_SESSION['cliente_id'])) { 
    echo "error_sesion"; 
    exit(); 
}
require __DIR__ . "/administrador/funciones/conecta.php";
$con = conecta();

$accion = isset($_POST['accion']) ? $_POST['accion'] : '';
function obtenerTotalPedidoCompleto($con, $id_item_cualquiera) {
    $sql_ped = "SELECT id_pedido FROM pedidos_productos WHERE id = $id_item_cualquiera";
    $res_p = $con->query($sql_ped);
    if(!$res_p || $res_p->num_rows == 0) return 0;
    $f = $res_p->fetch_array();
    $id_pedido = $f['id_pedido'];
    
    $res_calc = $con->query("SELECT SUM(cantidad * precio) AS total_nuevo FROM pedidos_productos WHERE id_pedido = $id_pedido");
    $f_calc = $res_calc->fetch_array();
    return $f_calc['total_nuevo'] ? floatval($f_calc['total_nuevo']) : 0;
}
if ($accion === "agregar") {
    $id_cliente = $_SESSION['cliente_id'];
    $id_producto = intval($_POST['id_producto']);
    $cantidad = intval($_POST['cantidad']);

    if ($id_producto <= 0 || $cantidad <= 0) {
        echo "datos_invalidos";
        exit();
    }
    $sql_prod = "SELECT precio, stock FROM productos WHERE id = $id_producto AND eliminado = 0";
    $res_prod = $con->query($sql_prod);
    if (!$res_prod || $res_prod->num_rows == 0) {
        echo "producto_no_existe";
        exit();
    }
    $prod_info = $res_prod->fetch_array();
    $precio = $prod_info['precio'];
    $stock_disponible = $prod_info['stock'];
    $sql_ped = "SELECT id FROM pedidos WHERE id_cliente = $id_cliente AND status = 0 LIMIT 1";
    $res_ped = $con->query($sql_ped);

    if ($res_ped && $res_ped->num_rows > 0) {
        $pedido = $res_ped->fetch_array();
        $id_pedido = $pedido['id'];
    } else {
        $sql_nuevo_ped = "INSERT INTO pedidos (fecha, id_cliente, status) VALUES (NOW(), $id_cliente, 0)";
        $con->query($sql_nuevo_ped);
        $id_pedido = $con->insert_id;
    }

    $sql_ext = "SELECT id, cantidad FROM pedidos_productos WHERE id_pedido = $id_pedido AND id_producto = $id_producto LIMIT 1";
    $res_ext = $con->query($sql_ext);

    if ($res_ext && $res_ext->num_rows > 0) {
        $ext = $res_ext->fetch_array();
        $nueva_cantidad = $ext['cantidad'] + $cantidad;
        if ($nueva_cantidad > $stock_disponible) {
            echo "limite_stock";
            exit();
        }

        $con->query("UPDATE pedidos_productos SET cantidad = $nueva_cantidad WHERE id = " . $ext['id']);
    } else {
        if ($cantidad > $stock_disponible) {
            echo "limite_stock";
            exit();
        }

        $con->query("INSERT INTO pedidos_productos (id_pedido, id_producto, cantidad, precio) VALUES ($id_pedido, $id_producto, $cantidad, '$precio')");
    }
    
    echo "ok";
    exit();
}
if ($accion === "delete") {
    $id = intval($_POST['id']);
    $total_nuevo = obtenerTotalPedidoCompleto($con, $id);
    $con->query("DELETE FROM pedidos_productos WHERE id = $id");
    echo json_encode(["status" => "ok", "total" => $total_nuevo]);
    exit();
}

if ($accion === "update") {
    $id = intval($_POST['id']);
    $cantidad = intval($_POST['cantidad']);
    
    $sql_st = "SELECT prod.stock, prod.nombre FROM productos prod 
               INNER JOIN pedidos_productos pp ON pp.id_producto = prod.id 
               WHERE pp.id = $id";
    $res_st = $con->query($sql_st);
    $prod = $res_st->fetch_array();
    
    if($prod['stock'] < $cantidad) {
        $con->query("UPDATE pedidos_productos SET cantidad = " . $prod['stock'] . " WHERE id = $id");
        $total_actual = obtenerTotalPedidoCompleto($con, $id);
        echo json_encode([
            "status" => "error", 
            "mensaje" => "Solo hay " . $prod['stock'] . " unidades disponibles.",
            "stock_actual" => $prod['stock'],
            "total" => $total_actual
        ]);
        exit();
    }
    
    $con->query("UPDATE pedidos_productos SET cantidad = $cantidad WHERE id = $id");
    $total_nuevo = obtenerTotalPedidoCompleto($con, $id);
    
    echo json_encode(["status" => "ok", "total" => $total_nuevo]);
    exit();
}

if ($accion === "finalizar") {
    $id_pedido = intval($_POST['id']);
    $con->query("UPDATE pedidos SET status = 1, fecha = NOW() WHERE id = $id_pedido");
    echo "ok";
    exit();
}
?>