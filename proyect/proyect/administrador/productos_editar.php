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
    <title>Manty Admin - Editar Producto</title>
    <script src="js/jquery-3.3.1.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; margin: 0; }
        .form-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 450px; margin: 40px auto; }
        input[type="text"], input[type="number"], textarea, input[type="file"] { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        input[type="button"] { width: 100%; background-color: #ff9800; color: white; padding: 12px; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer; }
        #mensaje { display: none; padding: 10px; margin-top: 15px; border-radius: 5px; font-weight: bold; text-align: center; background-color: #f8d7da; color: #721c24; }
    </style>
    <script>
        var codigoValido = true;

        function verificarCodigo() {
            var codigo = $("#codigo").val().trim();
            var id = $("#id").val();
            $.ajax({
                url: 'productos_verificar_codigo.php',
                type: 'POST',
                data: { codigo: codigo, id: id },
                success: function(res) {
                    if(res.trim() === "existe") {
                        $("#error-codigo").html("Código ocupado por otro producto.").show();
                        codigoValido = false;
                    } else {
                        $("#error-codigo").hide();
                        codigoValido = true;
                    }
                }
            });
        }

        function actualizarProducto() {
            var nombre = $("#nombre").val().trim();
            var codigo = $("#codigo").val().trim();
            var costo  = $("#costo").val().trim();
            var precio = $("#precio").val().trim();
            var stock  = $("#stock").val().trim();

            if (nombre === "" || codigo === "" || costo === "" || precio === "" || stock === "") {
                $("#mensaje").html("Faltan campos obligatorios (Imagen es opcional en edición)").fadeIn();
                setTimeout(function() { $("#mensaje").fadeOut(); }, 4000);
                return;
            }

            if(!codigoValido) { return; }
            document.FormProducto.submit();
        }
    </script>
</head>
<body>
    <?php include("menu.php"); ?>
    <div class="form-container">
        <h2>Editar Producto Manty</h2>
        <form name="FormProducto" method="POST" action="productos_update.php" enctype="multipart/form-data">
            <input type="hidden" id="id" name="id" value="<?php echo $p['id']; ?>">
            
            <label>Código:</label>
            <input type="text" id="codigo" name="codigo" value="<?php echo $p['codigo']; ?>" onblur="verificarCodigo();">
            <div id="error-codigo" style="color:red; font-size:12px;"></div>

            <label>Nombre:</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($p['nombre']); ?>">
            
            <label>Descripción:</label>
            <textarea id="descripcion" name="descripcion" rows="3"><?php echo htmlspecialchars($p['descripcion']); ?></textarea>
            
            <label>Costo ($):</label>
            <input type="number" step="0.01" id="costo" name="costo" value="<?php echo $p['costo']; ?>">
            
            <label>Precio ($):</label>
            <input type="number" step="0.01" id="precio" name="precio" value="<?php echo $p['precio']; ?>">
            
            <label>Stock Disponible:</label>
            <input type="number" id="stock" name="stock" value="<?php echo $p['stock']; ?>">
            
            <label>Cambiar Imagen (Opcional):</label>
            <input type="file" id="archivo" name="archivo" accept="image/*">
            <p style="font-size:11px; color:#777;">Imagen actual: <?php echo $p['archivo']; ?></p>

            <input type="button" value="Actualizar Cambios" onclick="actualizarProducto();">
        </form>
        <div id="mensaje"></div>
    </div>
</body>
</html>