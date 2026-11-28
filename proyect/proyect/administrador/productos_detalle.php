<?php
session_start();
if (!isset($_SESSION['nombreUser']) || empty($_SESSION['nombreUser'])) {
    header("Location: index.php");
    exit();
}
require "funciones/conecta.php";
$con = conecta();
$id = intval($_GET['id']);
$res = $con->query("SELECT * FROM productos WHERE id = $id AND eliminado = 0");
if($res->num_rows == 0) { header("Location: productos_lista.php"); exit(); }
$p = $res->fetch_array();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Manty Admin - Ficha Técnica</title>
    <script src="js/jquery-3.3.1.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; margin: 0; }
        .detalle-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 12px rgba(0,0,0,0.1); max-width: 600px; margin: 40px auto; display: flex; gap: 20px; }
        .info { flex: 1; }
        .img-box img { max-width: 200px; border-radius: 5px; border: 1px solid #ddd; }
        .badge { background: #2c3e50; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px; }
        .btn-regresar { display: inline-block; margin-top: 15px; padding: 8px 15px; background: #2196F3; color: white; text-decoration: none; border-radius: 4px; font-weight: bold; }
    </style>
</head>
<body>
    <?php include("menu.php"); ?>
    <div class="detalle-container">
        <div class="info">
            <h2><?php echo htmlspecialchars($p['nombre']); ?></h2>
            <p><span class="badge">Código: <?php echo $p['codigo']; ?></span></p>
            <p><strong>Descripción:</strong><br><?php echo nl2br(htmlspecialchars($p['descripcion'])); ?></p>
            <p><strong>Costo producción:</strong> $<?php echo $p['costo']; ?> MXN</p>
            <p><strong>Precio comercial:</strong> $<?php echo $p['precio']; ?> MXN</p>
            <p><strong>Existencias actuales:</strong> <?php echo $p['stock']; ?> unidades</p>
            <a href="productos_lista.php" class="btn-regresar">🡴 Regresar al Listado</a>
        </div>
        <div class="img-box">
            <p><strong>Muestra:</strong></p>
            <img src="archivos/<?php echo $p['archivo']; ?>" alt="Producto Manty">
        </div>
    </div>
</body>
</html>