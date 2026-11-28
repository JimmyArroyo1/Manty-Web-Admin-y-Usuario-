<?php
session_start();
if (!isset($_SESSION['nombreUser']) || empty($_SESSION['nombreUser'])) {
    header("Location: index.php");
    exit();
}
require "funciones/conecta.php";
$con = conecta();

$id_pedido = intval($_GET['id']);

// 1. Obtener la información general del pedido y el cliente
$sqlPedido = "SELECT p.id, p.fecha, CONCAT(c.nombre, ' ', c.apellidos) AS cliente, c.correo 
              FROM pedidos p 
              INNER JOIN clientes c ON p.id_cliente = c.id 
              WHERE p.id = $id_pedido AND p.status = 1";
$resPedido = $con->query($sqlPedido);

if ($resPedido->num_rows == 0) {
    header("Location: pedidos_lista.php");
    exit();
}
$pedido = $resPedido->fetch_array();

// 2. Obtener la lista de productos asociados al pedido
$sqlProductos = "SELECT pp.cantidad, pp.precio AS precio_compra, prod.nombre, prod.archivo 
                 FROM pedidos_productos pp 
                 INNER JOIN productos prod ON pp.id_producto = prod.id 
                 WHERE pp.id_pedido = $id_pedido";
$resProductos = $con->query($sqlProductos);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Manty Admin - Detalle de Pedido</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; margin: 0; padding: 0; }
        .contenido-principal { padding: 20px; display: flex; flex-direction: column; align-items: center; }
        .contenedor-detalle { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: max-content; max-width: 95vw; }
        .info-general { background: #f8f9fa; padding: 15px; border-radius: 6px; margin-bottom: 20px; border-left: 4px solid #2c3e50; }
        .info-general p { margin: 5px 0; }
        table { width: max-content; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px 20px; border: 1px solid #ddd; text-align: left; vertical-align: middle; white-space: nowrap; }
        th { background-color: #2c3e50; color: white; }
        .img-producto { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid #ccc; }
        .fila-total { background-color: #eaeded; font-weight: bold; font-size: 16px; }
        .btn-regresar { display: inline-block; margin-bottom: 15px; padding: 8px 15px; background: #2196F3; color: white; text-decoration: none; border-radius: 4px; font-weight: bold; }
    </style>
</head>
<body>
    <?php include("menu.php"); ?>
    <div class="contenido-principal">
        <div class="contenedor-detalle">
            <a href="pedidos_lista.php" class="btn-regresar">🡴 Volver a Pedidos</a>
            
            <div class="info-general">
                <h3 style="margin-top: 0; color: #2c3e50;">Información General del Pedido</h3>
                <p><strong>ID Pedido:</strong> #<?php echo $pedido['id']; ?></p>
                <p><strong>Cliente:</strong> <?php echo htmlspecialchars($pedido['cliente']); ?> (<?php echo htmlspecialchars($pedido['correo']); ?>)</p>
                <p><strong>Fecha de Transacción:</strong> <?php echo date("d/m/Y H:i:s", strtotime($pedido['fecha'])); ?></p>
            </div>

            <h3 style="color: #2c3e50; margin-bottom: 5px;">Artículos Solicitados</h3>
            <table>
                <thead>
                    <tr>
                        <th>Imagen</th>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Costo Unitario</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $totalPedido = 0;
                    while ($item = $resProductos->fetch_array()) {
                        $subtotal = $item['cantidad'] * $item['precio_compra'];
                        $totalPedido += $subtotal;
                        
                        echo "<tr>
                                <td style='text-align: center;'>
                                    <img src='archivos/".$item['archivo']."' class='img-producto' alt='Prenda Manty'>
                                </td>
                                <td>".htmlspecialchars($item['nombre'])."</td>
                                <td>".$item['cantidad']." u.</td>
                                <td>$".number_format($item['precio_compra'], 2)."</td>
                                <td>$".number_format($subtotal, 2)."</td>
                              </tr>";
                    }
                    ?>
                    <tr class="fila-total">
                        <td colspan="4" style="text-align: right;">TOTAL DEL PEDIDO:</td>
                        <td style="color: #c0392b;">$<?php echo number_format($totalPedido, 2); ?> MXN</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>