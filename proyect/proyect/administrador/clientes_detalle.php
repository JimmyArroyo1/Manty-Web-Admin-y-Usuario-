<?php
session_start();
if (!isset($_SESSION['nombreUser']) || empty($_SESSION['nombreUser'])) {
    header("Location: index.php");
    exit();
}
require "funciones/conecta.php";
$con = conecta();
$id = intval($_GET['id']);
$res = $con->query("SELECT * FROM clientes WHERE id = $id AND eliminado = 0");
if($res->num_rows == 0) { header("Location: clientes_lista.php"); exit(); }
$c = $res->fetch_array();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Manty Admin - Detalle de Cliente</title>
    <style>
        .detalle-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 12px rgba(0,0,0,0.1); max-width: 500px; margin: 40px auto; font-family: Arial, sans-serif; }
        .dato-linea { margin: 12px 0; font-size: 15px; border-bottom: 1px solid #eee; padding-bottom: 6px; }
        .btn-regresar { display: inline-block; margin-top: 15px; padding: 8px 15px; background: #2196F3; color: white; text-decoration: none; border-radius: 4px; font-weight: bold; }
    </style>
</head>
<body>
    <?php include("menu.php"); ?>
    <div class="detalle-container">
        <h2 style="color: #2c3e50; margin-top:0;">Ficha del Cliente</h2>
        <div class="dato-linea"><strong>ID de Cliente:</strong> <?php echo $c['id']; ?></div>
        <div class="dato-linea"><strong>Nombre Completo:</strong> <?php echo htmlspecialchars($c['nombre'] . ' ' . $c['apellidos']); ?></div>
        <div class="dato-linea"><strong>Correo Electrónico:</strong> <?php echo htmlspecialchars($c['correo']); ?></div>
        <div class="dato-linea"><strong>Teléfono / Celular:</strong> <?php echo htmlspecialchars($c['telefono']); ?></div>
        <a href="clientes_lista.php" class="btn-regresar">🡴 Volver al Directorio</a>
    </div>
</body>
</html>