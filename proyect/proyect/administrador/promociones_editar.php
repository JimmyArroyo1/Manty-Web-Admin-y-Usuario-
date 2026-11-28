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
    <title>Manty Admin - Editar Promoción</title>
    <script src="js/jquery-3.3.1.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; margin: 0; }
        .form-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 450px; margin: 40px auto; }
        input[type="text"], input[type="number"], input[type="file"] { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        input[type="button"] { width: 100%; background-color: #ff9800; color: white; padding: 12px; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer; }
        #mensaje { display: none; padding: 10px; margin-top: 15px; border-radius: 5px; font-weight: bold; text-align: center; background-color: #f8d7da; color: #721c24; }
    </style>
    <script>
        function actualizarPromocion() {
            var nombre    = $("#nombre").val().trim();
            var codigo    = $("#codigo").val().trim();
            var descuento = $("#descuento").val().trim();

            // REQUERIMIENTO: Texto obligatorio, la imagen es opcional aquí.
            if (nombre === "" || codigo === "" || descuento === "") {
                $("#mensaje").html("Faltan campos obligatorios textuales.").fadeIn();
                setTimeout(function() { $("#mensaje").fadeOut(); }, 4000);
                return;
            }

            document.FormPromo.submit();
        }
    </script>
</head>
<body>
    <?php include("menu.php"); ?>
    <div class="form-container">
        <h2>Editar Promoción</h2>
        <form name="FormPromo" method="POST" action="promociones_update.php" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
            
            <label>Nombre de Campaña:</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($p['nombre']); ?>">
            
            <label>Cupón / Código:</label>
            <input type="text" id="codigo" name="codigo" value="<?php echo htmlspecialchars($p['codigo']); ?>">
            
            <label>Descuento (%):</label>
            <input type="number" id="descuento" name="descuento" value="<?php echo $p['descuento']; ?>">
            
            <label>Cambiar Banner (Opcional):</label>
            <input type="file" id="archivo" name="archivo" accept="image/*">
            <p style="font-size:11px; color:#777;">Imagen actual: <?php echo $p['archivo']; ?></p>

            <input type="button" value="Actualizar Promoción" onclick="actualizarPromocion();">
        </form>
        <div id="mensaje"></div>
    </div>
</body>
</html>