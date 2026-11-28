<?php
session_start();
require "administrador/funciones/conecta.php";
$con = conecta();

$sql_promo = "SELECT * FROM promociones WHERE eliminado = 0 ORDER BY RAND() LIMIT 1";
$res_promo = $con ? $con->query($sql_promo) : null;
$promo = ($res_promo && $res_promo->num_rows > 0) ? $res_promo->fetch_array() : null;

$sql_prod = "SELECT * FROM productos WHERE eliminado = 0 AND stock > 0 ORDER BY RAND() LIMIT 6";
$res_prod = $con ? $con->query($sql_prod) : null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="administrador/imagenes/mantybkn.png">
    <title>Manty - Tienda Oficial</title>
</head>
<body style="margin:0; background:#f9f9f9; font-family:Arial, sans-serif;">

    <?php include "header.php"; ?>

    <div style="width: 100%; max-width: 1200px; margin: 30px auto; padding: 0 15px; box-sizing: border-box;">
        <?php if ($promo): ?>
            <a href="promocion_detalle.php?id=<?php echo $promo['id']; ?>" style="text-decoration: none;">
                <div style="width: 100%; height: 350px; background-image: url('administrador/archivos/<?php echo $promo['archivo']; ?>'); background-size: cover; background-position: center; border-radius: 8px; display: flex; align-items: flex-end; padding: 40px; box-sizing: border-box; box-shadow: inset 0 -120px 80px rgba(0,0,0,0.5); margin-bottom: 40px;">
                    <h1 style="color: #fff; font-size: 36px; margin: 0; font-family: Arial, sans-serif; letter-spacing: 1px;"><?php echo htmlspecialchars($promo['nombre']); ?></h1>
                </div>
            </a>
        <?php endif; ?>

        <main>
            <h2 style="font-size: 22px; color: #111; margin-bottom: 25px; letter-spacing: 0.5px;">PRODUCTOS DESTACADOS</h2>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 30px;">
                <?php 
                if ($res_prod && $res_prod->num_rows > 0):
                    while ($p = $res_prod->fetch_array()): 
                ?>
                    <div style="background: #fff; border: 1px solid #eee; border-radius: 6px; padding: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.03); display: flex; flex-direction: column; justify-content: space-between; min-height: 400px;">
                        <a href="producto_detalle.php?id=<?php echo $p['id']; ?>" style="text-decoration: none; color: inherit; display: block; margin-bottom: 15px;">
                            <div style="width: 100%; height: 250px; background-image: url('administrador/archivos/<?php echo $p['archivo']; ?>'); background-size: cover; background-position: center; border-radius: 4px; margin-bottom: 15px;"></div>
                            <h3 style="font-size: 15px; font-weight: bold; color: #333; margin: 0 0 8px 0; height: 36px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;"><?php echo htmlspecialchars($p['nombre']); ?></h3>
                            <p style="font-size: 16px; font-weight: bold; color: #0f8500; margin: 0;">$<?php echo number_format($p['precio'], 2); ?></p>
                        </a>

                        <?php if (isset($_SESSION['cliente_id'])): ?>
                            <div style="display: flex; gap: 10px; margin-top: auto; align-items: center;">
                                <input type="number" id="cant-idx-<?php echo $p['id']; ?>" value="1" min="1" max="<?php echo $p['stock']; ?>" style="width: 60px; padding: 8px; border: 1px solid #ccc; border-radius: 4px; text-align: center; font-size: 14px;">
                                <button onclick="agregarAlCarrito(<?php echo $p['id']; ?>, document.getElementById('cant-idx-<?php echo $p['id']; ?>').value);" style="flex:1; background: #28a745; color: #fff; border: none; padding: 8px; border-radius: 4px; font-weight: bold; cursor: pointer; transition: background 0.2s;">Agregar al carrito</button>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php 
                    endwhile; 
                else:
                    echo "<p style='grid-column: 1/-1; text-align: center; color: #777;'>No hay productos disponibles en este momento.</p>";
                endif;
                ?>
            </div>
        </main>
    </div>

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