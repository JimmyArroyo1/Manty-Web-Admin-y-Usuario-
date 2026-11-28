<?php
session_start();
require "administrador/funciones/conecta.php";
$con = conecta();

$id = intval($_GET['id']);
$res = $con->query("SELECT * FROM productos WHERE id = $id AND eliminado = 0");
if($res->num_rows == 0) { header("Location: productos.php"); exit(); }
$p = $res->fetch_array();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="administrador/imagenes/mantybkn.png">
    <title>Manty - <?php echo htmlspecialchars($p['nombre']); ?></title>
</head>
<body style="margin:0; background:#f9f9f9; font-family:Arial, sans-serif;">
    <?php include "header.php"; ?>

    <main style="max-width: 1000px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); display: flex; gap: 40px; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 300px;">
            <img src="administrador/archivos/<?php echo $p['archivo']; ?>" style="width: 100%; max-height: 500px; object-fit: cover; border-radius: 6px; border: 1px solid #eee;">
        </div>
        
        <div style="flex: 1; min-width: 300px; display: flex; flex-direction: column; justify-content: center;">
            <h2 style="font-size: 28px; color: #111; margin: 0 0 10px 0;"><?php echo htmlspecialchars($p['nombre']); ?></h2>
            <p style="font-size: 15px; color: #444; margin: 0 0 30px 0; line-height: 1.6; border-top: 1px solid #eee; padding-top: 20px;"><?php echo nl2br(htmlspecialchars($p['descripcion'])); ?></p>
            <p style="font-size: 14px; color: #438a00; margin: 0 0 20px 0; line-height: 1.6;">Código de artículo: #<?php echo $p['codigo']; ?><br>Disponibles en inventario: <?php echo $p['stock']; ?></p>
            
            <p style="font-size: 24px; font-weight: bold; color: #f50000; margin: 0 0 30px 0;">$<?php echo number_format($p['precio'], 2); ?></p>
            
            <?php if (isset($_SESSION['cliente_id'])): ?>
                <?php if ($p['stock'] > 0): ?>
                    <div style="display: flex; gap: 15px; align-items: center;">
                        <input type="number" id="cant-det" value="1" min="1" max="<?php echo $p['stock']; ?>" style="width: 70px; padding: 10px; border: 1px solid #ccc; border-radius: 4px; text-align: center; font-size:16px;">
                        <button onclick="agregarAlCarrito(<?php echo $p['id']; ?>, document.getElementById('cant-det').value);" style="background: #28a745; color: #fff; border: none; padding: 12px 30px; border-radius: 4px; font-size:16px; font-weight: bold; cursor: pointer; transition: background 0.3s;">Añadir al Pedido</button>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <p style="background: #fff3cd; color: #856404; padding: 12px; border-radius: 4px; font-size: 14px; font-weight: bold; text-align: center;">Inicia sesión para poder adquirir este artículo.</p>
            <?php endif; ?>
        </div>
    </main>

    <?php include "footer.php"; ?>

    <script>
    function agregarAlCarrito(idProducto, cantidad) {
        var cantInt = parseInt(cantidad);
        if(isNaN(cantInt) || cantInt < 1) {
            alert("Por favor, selecciona una cantidad válida.");
            return;
        }

        var formData = new FormData();
        formData.append('accion', 'agregar');
        formData.append('id_producto', idProducto);
        formData.append('cantidad', cantInt);

        // CORRECCIÓN: Cambiado 'insertarProducto.php' por 'carrito_operaciones.php'
        fetch('carrito_operaciones.php', {
            method: 'POST',
            body: formData
        })
        .then(function(res) { 
            return res.text(); 
        })
        .then(function(data) {
            alert("¡Producto añadido al carrito con éxito!");
        })
        .catch(function(err) {
            console.error("Error:", err);
            alert("Hubo un problema al agregar el producto.");
        });
    }
    </script>
</body>
</html>