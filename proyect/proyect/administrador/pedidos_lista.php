<?php
session_start();
if (!isset($_SESSION['nombreUser']) || empty($_SESSION['nombreUser'])) {
    header("Location: index.php");
    exit();
}
require "funciones/conecta.php";
$con = conecta();

// Selecciona solo los pedidos con status = 1 (Cerrados) unidos al cliente correspondiente
$sql = "SELECT p.id, p.fecha, CONCAT(c.nombre, ' ', c.apellidos) AS cliente 
        FROM pedidos p 
        INNER JOIN clientes c ON p.id_cliente = c.id 
        WHERE p.status = 1 
        ORDER BY p.fecha DESC";
$res = $con->query($sql);
$num = $res->num_rows;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Manty Admin - Pedidos</title>
    <script src="js/jquery-3.3.1.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; margin: 0; padding: 0; }
        .contenido-principal { padding: 20px; display: flex; justify-content: center; }
        .contenedor-tabla { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: max-content; max-width: 95vw; overflow-x: auto; }
        .encabezado-lista { border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 10px; }
        table { width: max-content; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px 20px; border: 1px solid #ddd; text-align: left; white-space: nowrap; }
        th { background-color: #2c3e50; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #f1f1f1; }
        .btn-detalle { display: inline-block; padding: 6px 12px; background-color: #2196F3; color: white; text-decoration: none; border-radius: 4px; font-size: 12px; font-weight: bold; text-align: center; }
        .btn-detalle:hover { background-color: #0b7dda; }
    </style>
</head>
<body>
    <?php include("menu.php"); ?>
    <div class="contenido-principal">
        <div class="contenedor-tabla">
            <div class="encabezado-lista">
                <h2 style="margin: 0; color: #2c3e50;">Historial de Pedidos Cerrados Manty (<?php echo $num; ?>)</h2>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID Pedido</th>
                        <th>Cliente</th>
                        <th>Fecha de Compra</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($num == 0) {
                        echo "<tr><td colspan='4' style='text-align:center; color:#777;'>No hay pedidos cerrados registrados.</td></tr>";
                    } else {
                        while ($row = $res->fetch_array()) {
                            // Formatear la fecha a un estilo más limpio
                            $fechaFormateada = date("d/m/Y H:i:s", strtotime($row['fecha']));
                            echo "<tr>
                                    <td>#".$row['id']."</td>
                                    <td>".htmlspecialchars($row['cliente'])."</td>
                                    <td>".$fechaFormateada."</td>
                                    <td>
                                        <a href='pedidos_detalle.php?id=".$row['id']."' class='btn-detalle'>VER DETALLE</a>
                                    </td>
                                  </tr>";
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>