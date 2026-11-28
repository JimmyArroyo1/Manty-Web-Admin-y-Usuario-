<?php
session_start();
if (!isset($_SESSION['nombreUser']) || empty($_SESSION['nombreUser'])) {
    header("Location: index.php");
    exit();
}
require "funciones/conecta.php";
$con = conecta();
$id = intval($_GET['id']);
$res = $con->query("SELECT * FROM promociones WHERE id = $id AND eliminado = 0");
if($res->num_rows == 0) { header("Location: promociones_lista.php"); exit(); }
$p = $res->fetch_array();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Manty Admin - Detalle de Promoción</title>
    <script src="js/jquery-3.3.1.min.js"></script>
    <style>
        .detalle-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 12px rgba(0,0,0,0.1); max-width: 600px; margin: 40px auto; text-align: center; font-family: Arial, sans-serif; }
        .banner img { max-width: 100%; border-radius: 5px; margin-top: 15px; border: 1px solid #ddd; }
        .badge { background: #e74c3c; color: white; padding: 5px 10px; border-radius: 4px; font-weight: bold; }
        .btn-regresar { display: inline-block; margin-top: 20px; padding: 8px 15px; background: #2196F3; color: white; text-decoration: none; border-radius: 4px; font-weight: bold; }
    </style>
</head>
<body>
    <?php include("menu.php"); ?>
    <div class="detalle-container">
        <h2><?php echo htmlspecialchars($p['nombre']); ?></h2>
        <p>Código de Promoción: <strong><?php echo htmlspecialchars($p['codigo']); ?></strong></p>
        <p>Beneficio: <span class="badge"><?php echo $p['descuento']; ?>% de Descuento Global</span></p>
        
        <div class="banner">
            <p><strong>Arte / Banner :</strong></p>
            <img src="archivos/<?php echo $p['archivo']; ?>" alt="Banner Manty">
        </div>
        <br>
        <a href="promociones_lista.php" class="btn-regresar">🡴 Regresar al Catálogo</a>
    </div>
</body>
</html>