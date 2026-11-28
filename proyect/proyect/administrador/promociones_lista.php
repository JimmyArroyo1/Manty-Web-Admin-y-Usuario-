<?php
session_start();
if (!isset($_SESSION['nombreUser']) || empty($_SESSION['nombreUser'])) {
    header("Location: index.php");
    exit();
}
require "funciones/conecta.php";
$con = conecta();

$sql = "SELECT * FROM promociones WHERE eliminado = 0";
$res = $con->query($sql);
$num = $res->num_rows;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Manty Admin - Promociones</title>
    <script src="js/jquery-3.3.1.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; margin: 0; padding: 0; }
        .contenido-principal { padding: 20px; display: flex; justify-content: center; }
        .contenedor-tabla { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: max-content; max-width: 95vw; overflow-x: auto; }
        .encabezado-lista { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 10px; gap: 40px; }
        .btn-registro { display: inline-block; background-color: #D96CA8; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; transition: background 0.3s; white-space: nowrap; }
        .btn-registro:hover { background-color: #218838; }
        table { width: max-content; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px 20px; border: 1px solid #ddd; text-align: left; white-space: nowrap; }
        th { background-color: #6c007a; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #f1f1f1; }
        .acciones-celda { display: flex; gap: 8px; }
        .btn-accion { display: inline-block; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 12px; font-weight: bold; text-align: center; border: none; cursor: pointer; color: white; white-space: nowrap; }
        .btn-detalle { background-color: #F2AB27; }
        .btn-editar { background-color: #005c23; }
        .btn-eliminar { background-color: #f44336; }
    </style>
</head>
<body>
    <?php include("menu.php"); ?>
    <div class="contenido-principal">
        <div class="contenedor-tabla">
            <div class="encabezado-lista">
                <h2 style="margin: 0; color: #2c3e50;">Campañas de Promoción Manty Street(<?php echo $num; ?>)</h2>
                <a href="promociones_alta.php" class="btn-registro">Nueva Promoción Manty</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cupón / Código</th>
                        <th>Nombre de Promoción</th>
                        <th>Descuento</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($row = $res->fetch_array()) {
                        echo "<tr id='fila-".$row['id']."'>
                                <td>".$row['id']."</td>
                                <td><strong>".$row['codigo']."</strong></td>
                                <td>".htmlspecialchars($row['nombre'])."</td>
                                <td>% ".$row['descuento']."</td>
                                <td class='acciones-celda'>
                                    <a href='promociones_detalle.php?id=".$row['id']."' class='btn-accion btn-detalle'>VER DETALLE</a>
                                    <a href='promociones_editar.php?id=".$row['id']."' class='btn-accion btn-editar'>EDITAR</a>
                                    <button class='btn-accion btn-eliminar' onclick='eliminarPromocion(".$row['id'].");'>ELIMINAR</button>
                                </td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <script>
        function eliminarPromocion(id) {
            if (confirm("¿Estás seguro de que deseas eliminar esta promoción?")) {
                $.ajax({
                    url: 'promociones_elimina.php',
                    type: 'POST',
                    data: { id: id },
                    success: function(res) {
                        if(res.trim() === "ok") {
                            $("#fila-" + id).fadeOut();
                        } else {
                            alert("Error al intentar eliminar la promoción.");
                        }
                    }
                });
            }
        }
    </script>
</body>
</html>