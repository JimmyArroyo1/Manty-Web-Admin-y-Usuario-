<?php
session_start();
require "administrador/funciones/conecta.php";
$con = conecta();

$sql = "SELECT * FROM productos WHERE eliminado = 0 ORDER BY id DESC";
$res = $con->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="administrador/imagenes/mantybkn.png">
    <title>Manty - Catálogo de Ropa</title>
</head>
<body style="margin:0; background:#f9f9f9; font-family:Arial, sans-serif;">
    <?php include "header.php"; ?>

    <main style="max-width: 1200px; margin: 40px auto; padding: 0 15px; box-sizing: border-box;">
        <h2 style="text-align: center; color: #111; margin-bottom: 30px;">NUESTRO CATÁLOGO COMPLETO</h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px;">
            <?php while ($p = $res->fetch_array()): ?>
                <div style="background: #fff; border: 1px solid #eee; border-radius: 6px; padding: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); display: flex; flex-direction: column; justify-content: space-between; min-height: 420px;">
                    <a href="producto_detalle.php?id=<?php echo $p['id']; ?>" style="text-decoration: none; color: inherit; display: block;">
                        <div style="width: 100%; height: 280px; background-image: url('administrador/archivos/<?php echo $p['archivo']; ?>'); background-size: cover; background-position: center; border-radius: 4px; margin-bottom: 15px;"></div>
                        <h3 style="font-size: 16px; font-weight: bold; color: #333; margin: 0 0 10px 0;"><?php echo htmlspecialchars($p['nombre']); ?></h3>
                        <p style="font-size: 18px; font-weight: bold; color:green; margin:0 0 15px 0;">$<?php echo number_format($p['precio'], 2); ?></p>
                    </a>

                    <?php if (isset($_SESSION['cliente_id'])): ?>
                        <div style="display: flex; gap: 10px; margin-top: auto; align-items: center;">
                            <input type="number" id="cant-cat-<?php echo $p['id']; ?>" value="1" min="1" max="<?php echo $p['stock']; ?>" style="width: 60px; padding: 8px; border: 1px solid #ccc; border-radius: 4px; text-align: center;">
                            <button onclick="agregarAlCarrito(<?php echo $p['id']; ?>, document.getElementById('cant-cat-<?php echo $p['id']; ?>').value);" style="flex:1; background: #28a745; color: #fff; border: none; padding: 8px; border-radius: 4px; font-weight: bold; cursor: pointer;">Agregar al carrito</button>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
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

        // CORRECCIÓN: Apuntamos al archivo correcto de transacciones
        fetch('carrito_operaciones.php', {
            method: 'POST',
            body: formData
        })
        .then(function(res) { 
            return res.text(); 
        })
        .then(function(data) {
            if(data.trim() === "error") {
                alert("Debes iniciar sesión para agregar productos.");
            } else {
                alert("¡Producto añadido al carrito con éxito!");
            }
        })
        .catch(function(err) {
            console.error("Error:", err);
            alert("Hubo un problema al agregar el producto.");
        });
    }
    </script>
</body>
</html>