<?php
session_start();
require "administrador/funciones/conecta.php";
$con = conecta();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Consultar los datos de la promoción haciendo clic
$sql = "SELECT * FROM promociones WHERE id = $id AND eliminado = 0";
$res = $con->query($sql);
$promo = ($res && $res->num_rows > 0) ? $res->fetch_array() : null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="administrador/imagenes/mantybkn.png">
    <title>Detalle de Promoción</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f9f9f9;">
    <?php include "header.php"; ?>
    
    <div style="max-width: 800px; margin: 40px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <?php if ($promo): ?>
            <h1><?php echo htmlspecialchars($promo['nombre']); ?></h1>
            <img src="administrador/archivos/<?php echo $promo['archivo']; ?>" style="width: 100%; max-height: 400px; object-fit: cover; border-radius: 4px;">
            <p style="font-size: 18px; margin-top: 20px;">Usa el código de descuento: <strong><?php echo htmlspecialchars($promo['codigo']); ?></strong></p>
        <?php else: ?>
            <p>La promoción solicitada no existe o ha sido eliminada.</p>
        <?php endif; ?>
    </div>

    <?php include "footer.php"; ?>
</body>
</html>