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
    <title>Manty Admin - Alta de Producto</title>
    <script src="js/jquery-3.3.1.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; margin: 0; }
        .form-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 450px; margin: 40px auto; }
        input[type="text"], input[type="number"], textarea, input[type="file"] { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        input[type="button"] { width: 100%; background-color: #28a745; color: white; padding: 12px; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer; }
        #mensaje { display: none; padding: 10px; margin-top: 15px; border-radius: 5px; font-weight: bold; text-align: center; background-color: #f8d7da; color: #721c24; }
        .error-codigo { color: #e74c3c; font-size: 12px; font-weight: bold; }
    </style>
    <script>
        var codigoValido = false;

        function verificarCodigo() {
            var codigo = $("#codigo").val().trim();
            if(codigo === "") return;

            $.ajax({
                url: 'productos_verificar_codigo.php',
                type: 'POST',
                data: { codigo: codigo },
                success: function(res) {
                    if(res.trim() === "existe") {
                        $("#error-codigo").html("El código de producto ya existe en Manty.").show();
                        codigoValido = false;
                    } else {
                        $("#error-codigo").hide();
                        codigoValido = true;
                    }
                }
            });
        }

        function guardarProducto() {
            var nombre = $("#nombre").val().trim();
            var codigo = $("#codigo").val().trim();
            var desc   = $("#descripcion").val().trim();
            var costo  = $("#costo").val().trim();
            var precio = $("#precio").val().trim();
            var stock  = $("#stock").val().trim();
            var arch   = $("#archivo").val();

            if (nombre === "" || codigo === "" || desc === "" || costo === "" || precio === "" || stock === "" || arch === "") {
                $("#mensaje").html("Todos los campos son obligatorios").fadeIn();
                setTimeout(function() { $("#mensaje").fadeOut(); }, 4000);
                return;
            }

            if(!codigoValido) {
                $("#mensaje").html("No puedes registrar un código duplicado").fadeIn();
                setTimeout(function() { $("#mensaje").fadeOut(); }, 4000);
                return;
            }

            document.FormProducto.submit();
        }
    </script>
</head>
<body>
    <?php include("menu.php"); ?>
    <div class="form-container">
        <h2>Alta de Producto Manty</h2>
        <form name="FormProducto" method="POST" action="productos_salva.php" enctype="multipart/form-data">
            <input type="text" id="codigo" name="codigo" placeholder="Código de barra/producto (Ej: MNT-TSHIRT)" onblur="verificarCodigo();">
            <div id="error-codigo" class="error-codigo"></div>

            <input type="text" id="nombre" name="nombre" placeholder="Nombre (Ej: Tote Bag Manty Logo)">
            <textarea id="descripcion" name="descripcion" placeholder="Descripción detallada de la prenda/artículo" rows="3"></textarea>
            <input type="number" step="0.01" id="costo" name="costo" placeholder="Costo de producción ($)">
            <input type="number" step="0.01" id="precio" name="precio" placeholder="Precio de venta al público ($)">
            <input type="number" id="stock" name="stock" placeholder="Inventario inicial (Stock)">
            
            <label style="font-size: 13px; color: #555;">Imagen del producto:</label>
            <input type="file" id="archivo" name="archivo" accept="image/*">

            <input type="button" value="Guardar Producto" onclick="guardarProducto();">
        </form>
        <div id="mensaje"></div>
    </div>
</body>
</html>