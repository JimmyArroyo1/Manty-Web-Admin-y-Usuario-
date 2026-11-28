<?php
session_start();
if (!isset($_SESSION['nombreUser']) || empty($_SESSION['nombreUser'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Manty Admin - Alta de Promoción</title>
    <script src="js/jquery-3.3.1.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; margin: 0; }
        .form-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 450px; margin: 40px auto; }
        input[type="text"], input[type="number"], input[type="file"] { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        input[type="button"] { width: 100%; background-color: #28a745; color: white; padding: 12px; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer; }
        #mensaje { display: none; padding: 10px; margin-top: 15px; border-radius: 5px; font-weight: bold; text-align: center; background-color: #f8d7da; color: #721c24; }
    </style>
    <script>
        function guardarPromocion() {
            var nombre    = $("#nombre").val().trim();
            var codigo    = $("#codigo").val().trim();
            var descuento = $("#descuento").val().trim();
            var arch      = $("#archivo").val();

            // REQUERIMIENTO: Todos los campos obligatorios en el Alta
            if (nombre === "" || codigo === "" || descuento === "" || arch === "") {
                $("#mensaje").html("Todos los campos (incluyendo el Banner) son obligatorios").fadeIn();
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
        <h2>Alta de Promoción Manty</h2>
        <form name="FormPromo" method="POST" action="promociones_salva.php" enctype="multipart/form-data">
            <input type="text" id="nombre" name="nombre" placeholder="Nombre de la promoción (Ej: Buen Fin Manty)">
            <input type="text" id="codigo" name="codigo" placeholder="Cupón / Código (Ej: MANTY20)">
            <input type="number" id="descuento" name="descuento" placeholder="Porcentaje de Descuento (Ej: 20)">
            
            <label style="font-size: 13px; color: #555;">Banner / Imagen publicitaria:</label>
            <input type="file" id="archivo" name="archivo" accept="image/*">

            <input type="button" value="Guardar Promoción" onclick="guardarPromocion();">
        </form>
        <div id="mensaje"></div>
    </div>
</body>
</html>