<?php
session_start();
require "administrador/funciones/conecta.php";
$con = conecta();
if (!isset($_SESSION['cliente_id'])) {
    header("Location: login.php");
    exit();
}
$id_cliente = $_SESSION['cliente_id'];
$sql_pedido = "SELECT id FROM pedidos WHERE id_cliente = $id_cliente AND status = 0 LIMIT 1";
$res_pedido = $con->query($sql_pedido);
$pedido_abierto = ($res_pedido && $res_pedido->num_rows > 0) ? $res_pedido->fetch_array() : null;

$productos_en_carrito = false;
$id_pedido_actual = 0;

if ($pedido_abierto) {
    $id_pedido_actual = $pedido_abierto['id'];
    $sql_items = "SELECT d.id AS detalle_id, p.id AS producto_id, p.nombre, p.codigo, d.precio, p.archivo, d.cantidad, p.stock 
                  FROM pedidos_productos d
                  INNER JOIN productos p ON d.id_producto = p.id
                  WHERE d.id_pedido = $id_pedido_actual";
    $res_items = $con->query($sql_items);
    if ($res_items && $res_items->num_rows > 0) {
        $productos_en_carrito = true;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Manty - Carrito de Compras</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <style>
        /* Clase para el botón Continuar Compra con efecto hover de negro a verde */
        .btn-continuar-manty { 
            background: #111111; 
            color: #ffffff; 
            border: none; 
            padding: 14px; 
            font-size: 15px; 
            font-weight: bold; 
            border-radius: 4px; 
            cursor: pointer; 
            transition: background 0.3s ease, transform 0.2s ease;
        }
        .btn-continuar-manty:hover {
            background: #28a745;
        }
        .btn-continuar-manty:active {
            transform: scale(0.98);
        }
    </style>
</head>
<body style="margin:0; background:#f9f9f9; font-family:Arial, sans-serif;">

    <?php include "header.php"; ?>

    <main style="max-width: 1000px; margin: 40px auto; padding: 0 20px; box-sizing: border-box;">
        
        <?php if (!$productos_en_carrito): ?>
            <div id="carrito-vacio" style="text-align: center; background:#fff; padding: 50px; border-radius:8px; box-shadow:0 4px 15px rgba(0,0,0,0.05);">
                <span style="font-size: 60px;">🛒</span>
                <h3 style="margin: 20px 0 10px 0; color: #111;">Tu carrito está vacío</h3>
                <p style="color: #777; margin-bottom: 25px;">¡Explora nuestra tienda y añade tus prendas favoritas!</p>
                <a href="index.php" style="background: #111; color: #fff; text-decoration: none; padding: 12px 25px; border-radius: 4px; font-weight: bold; font-size: 14px;">Ir a la tienda</a>
            </div>
        <?php else: ?>

            <div id="contenedor-principal-carrito">
                
                <div style="display:flex; justify-content:center; gap:20px; margin-bottom:30px; font-weight:bold;">
                    <span id="indicador-p1" style="color:#111; border-bottom: 2px solid #111; padding-bottom:5px;">1. Revisar Productos</span>
                    <span id="indicador-p2" style="color:#aaa; padding-bottom:5px;">2. Confirmación Final</span>
                </div>

                <div id="paso-1">
                    <h2 style="color:#111; border-bottom:1px solid #eee; padding-bottom:10px;">PASO 1: MODIFICAR ARTÍCULOS</h2>
                    
                    <div style="background:#fff; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.03); overflow:hidden; margin-bottom:20px;">
                        <?php 
                        $total_general = 0;
                        $res_items->data_seek(0);
                        while ($item = $res_items->fetch_array()): 
                            $subtotal = $item['precio'] * $item['cantidad'];
                            $total_general += $subtotal;
                        ?>
                            <div id="fila-p1-<?php echo $item['detalle_id']; ?>" style="display: flex; align-items: center; padding: 20px; border-bottom: 1px solid #eee; gap: 20px; flex-wrap: wrap;">
                                <img src="administrador/archivos/<?php echo $item['archivo']; ?>" style="width: 70px; height: 90px; object-fit: cover; border-radius: 4px; border:1px solid #eee;">
                                
                                <div style="flex: 2; min-width: 200px;">
                                    <h4 style="margin: 0 0 5px 0; color:#111;"><?php echo htmlspecialchars($item['nombre']); ?></h4>
                                    <p style="margin: 0; font-size: 13px; color:#777;">Código: <?php echo htmlspecialchars($item['codigo']); ?></p>
                                    <p style="margin: 5px 0 0 0; font-weight: bold; color:#333;">$<?php echo number_format($item['precio'], 2); ?></p>
                                </div>
                                
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <label style="font-size:13px; color:#555;">Cant:</label>
                                    <input type="number" 
                                           class="input-cantidad-global"
                                           data-id="<?php echo $item['detalle_id']; ?>" 
                                           data-precio="<?php echo $item['precio']; ?>"
                                           value="<?php echo $item['cantidad']; ?>" 
                                           min="1" 
                                           max="<?php echo $item['stock']; ?>" 
                                           onchange="actualizarCantidadAjax(this);"
                                           style="width: 60px; padding: 6px; border: 1px solid #ccc; border-radius: 4px; text-align: center;">
                                </div>
                                
                                <div style="flex: 1; text-align: right; min-width: 100px;">
                                    <span style="font-size: 13px; color:#777; display:block;">Subtotal</span>
                                    <span id="subtotal-p1-<?php echo $item['detalle_id']; ?>" style="font-weight: bold; color:#111; font-size:16px;">
                                        $<?php echo number_format($subtotal, 2); ?>
                                    </span>
                                </div>
                                
                                <div>
                                    <button onclick="eliminarProductoAjax(<?php echo $item['detalle_id']; ?>);" style="background:none; border:none; color:#dc3545; font-size:14px; font-weight:bold; cursor:pointer; padding:5px;">Eliminar</button>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>

                    <div style="text-align: right; background:#fff; padding:20px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.03);">
                        <h3 style="margin:0 0 20px 0; color:#333;">Total del Pedido: <span class="total-pedido-global" style="color:#111; font-size:24px;">$<?php echo number_format($total_general, 2); ?></span></h3>
                        <button onclick="irAlPaso2();"class="btn-continuar-manty">Continuar con el pago ➔</button>
                    </div>
                </div>

                <div id="paso-2" style="display: none;">
                    <h2 style="color:#111; border-bottom:1px solid #eee; padding-bottom:10px;">PASO 2: CONFIRMAR Y FINALIZAR</h2>
                    
                    <div id="espejo-productos-p2" style="background:#fff; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.03); overflow:hidden; margin-bottom:20px;">
                        </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; background:#fff; padding:20px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.03);">
                        <button onclick="regresarAlPaso1();" style="background:none; border:1px solid #ccc; color:#555; padding:10px 20px; font-size:14px; font-weight:bold; border-radius:4px; cursor:pointer;">⬅ Regresar al Paso 1</button>
                        
                        <div style="text-align: right;">
                            <h3 style="margin:0 0 10px 0; color:#333;">Total Final: <span class="total-pedido-global" style="color:#28a745; font-size:24px;">$<?php echo number_format($total_general, 2); ?></span></h3>
                            <button onclick="finalizarPedidoCompletoAjax(<?php echo $id_pedido_actual; ?>);" class="btn-continuar-manty">✔ Finalizar Pedido</button>
                        </div>
                    </div>
                </div>

                <div id="pantalla-exito" style="display: none; text-align: center; background:#fff; padding: 50px; border-radius:8px; box-shadow:0 4px 15px rgba(0,0,0,0.05);">
                    <span style="font-size: 60px; color:#28a745;">🎉</span>
                    <h2 style="margin: 20px 0 10px 0; color: #111;">¡Pedido Finalizado con Éxito!</h2>
                    <p style="color: #577; margin-bottom: 25px; font-size:16px;">Tu orden ha sido procesada correctamente y el dueño del sistema ha recibido tu solicitud.</p>
                    <a href="index.php" style="background: #111; color: #fff; text-decoration: none; padding: 12px 35px; border-radius: 4px; font-weight: bold; font-size: 15px;">Volver al Inicio</a>
                </div>

            </div>
            <div id="manty-modal-confirmacion" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.4); z-index: 99999; align-items: center; justify-content: center; backdrop-filter: blur(2px);">
                <div style="background: #ffffff; width: 100%; max-width: 400px; padding: 30px; border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.15); text-align: center; font-family: Arial, sans-serif; box-sizing: border-box; margin: 0 15px;">
                    <div style="font-size: 40px; margin-bottom: 15px; color: #dc3545;">🗑️</div>
                    
                    <h3 style="margin: 0 0 10px 0; color: #111111; font-size: 18px; letter-spacing: 0.5px; font-weight: bold;">¿ELIMINAR PRODUCTO?</h3>
                    <p style="margin: 0 0 25px 0; color: #666666; font-size: 14px; line-height: 1.5;">Se quitará este artículo por completo de tu carrito de compras.</p>
                    
                    <div style="display: flex; gap: 12px; justify-content: center;">
                        <button id="btn-cancelar-modal" style="flex: 1; background: #f5f5f5; color: #333333; border: 1px solid #e0e0e0; padding: 12px; border-radius: 4px; font-size: 14px; font-weight: bold; cursor: pointer; transition: background 0.2s;">
                            Conservar
                        </button>
                        <button id="btn-confirmar-modal" style="flex: 1; background: #111111; color: #ffffff; border: none; padding: 12px; border-radius: 4px; font-size: 14px; font-weight: bold; cursor: pointer; transition: background 0.2s;">
                            Sí, eliminar
                        </button>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <?php include "footer.php"; ?>

    <script>
    function formatearMoneda(valor) {
        return '$' + parseFloat(valor).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
    }
    function eliminarProductoAjax(idDetalle) {
        if (confirm("¿Estás seguro de que deseas eliminar este producto del carrito?")) {
            $.ajax({
                url: 'carrito_operaciones.php',
                type: 'POST',
                data: { accion: 'delete', id: idDetalle },
                success: function(respuesta) {
                    try {
                        var json = JSON.parse(respuesta);
                        if (json.status === "ok") {
                            $('#fila-p1-' + idDetalle).fadeOut(400, function() {
                                $(this).remove();
                                if ($('.input-cantidad-global').length === 0) {
                                    $('#contenedor-principal-carrito').html(`
                                        <div style="text-align: center; background:#fff; padding: 50px; border-radius:8px; box-shadow:0 4px 15px rgba(0,0,0,0.05);">
                                            <span style="font-size: 60px;">🛒</span>
                                            <h3 style="margin: 20px 0 10px 0; color: #111;">Tu carrito está vacío</h3>
                                            <p style="color: #777; margin-bottom: 25px;">¡Explora nuestra tienda y añade tus prendas favoritas!</p>
                                            <a href="index.php" style="background: #111; color: #fff; text-decoration: none; padding: 12px 25px; border-radius: 4px; font-weight: bold; font-size: 14px;">Ir a la tienda</a>
                                        </div>
                                    `);
                                }
                            });
                            $('.total-pedido-global').text(formatearMoneda(json.total));
                        } else {
                            alert("Error al remover el artículo.");
                        }
                    } catch(e) {
                        console.error(e);
                    }
                }
            });
        }
    }
    function actualizarCantidadAjax(inputElement) {
        var idDetalle = inputElement.getAttribute('data-id');
        var precioUni = parseFloat(inputElement.getAttribute('data-precio'));
        var nuevaCant = parseInt(inputElement.value); 

        if (isNaN(nuevaCant) || nuevaCant < 1) {
            alert("La cantidad mínima permitida es 1.");
            inputElement.value = 1;
            nuevaCant = 1;
        }
        $.ajax({
            url: 'carrito_operaciones.php',
            type: 'POST',
            data: { accion: 'update', id: idDetalle, cantidad: nuevaCant },
            success: function(respuesta) {
                try {
                    var json = JSON.parse(respuesta);
                    if (json.status === "ok") {
                        var nuevoSubtotal = precioUni * nuevaCant;
                        $('#subtotal-p1-' + idDetalle).text(formatearMoneda(nuevoSubtotal));
                        $('.total-pedido-global').text(formatearMoneda(json.total));
                    } else if (json.status === "error") {
                        alert(json.mensaje);
                        if(json.stock_actual) {
                            inputElement.value = json.stock_actual;
                            var subRevertido = precioUni * json.stock_actual;
                            $('#subtotal-p1-' + idDetalle).text(formatearMoneda(subRevertido));
                            $('.total-pedido-global').text(formatearMoneda(json.total));
                        }
                    }
                } catch(e) {
                    console.error("Error en respuesta JSON:", e, respuesta);
                }
            }
        });
    }

    function irAlPaso2() {
        $('#espejo-productos-p2').empty();

        $('.input-cantidad-global').each(function() {
            var idDetalle = $(this).attr('data-id');
            var cantidad = $(this).val();
            var subtotalTxt = $('#subtotal-p1-' + idDetalle).text();
            
            var nombreProducto = $('#fila-p1-' + idDetalle).find('h4').text();
            var codigoProducto = $('#fila-p1-' + idDetalle).find('p').first().text().replace('Código: ', '');

            var filaEstatica = `
                <div style="display:flex; align-items:center; padding:15px 20px; border-bottom:1px solid #f2f2f2; justify-content:space-between; gap:20px;">
                    <div style="display:flex; align-items:center; gap:20px;">
                        <div style="background:#f9f9f9; padding:5px 12px; border-radius:4px; font-weight:bold; color:#111;">
                            Cant: ${cantidad} x
                        </div>
                        <div>
                            <h4 style="margin:0 0 5px 0; color:#111;">${nombreProducto}</h4>
                            <small style="display:block; color:#777;">Código: ${codigoProducto}</small>
                        </div>
                    </div>
                    <div style="font-weight:bold; color:#111;">
                        ${subtotalTxt}
                    </div>
                </div>
            `;
            $('#espejo-productos-p2').append(filaEstatica);
        });

        $('#paso-1').hide();
        $('#paso-2').fadeIn(300);
        
        $('#indicador-p1').css({"color": "#aaa", "border-bottom": "none"});
        $('#indicador-p2').css({"color": "#111", "border-bottom": "2px solid #111"});
    }

    function regresarAlPaso1() {
        $('#paso-2').hide();
        $('#paso-1').fadeIn(300);
        
        $('#indicador-p2').css({"color": "#aaa", "border-bottom": "none"});
        $('#indicador-p1').css({"color": "#111", "border-bottom": "2px solid #111"});
    }

    function finalizarPedidoCompletoAjax(idPedido) {
        if (confirm("¿Estás seguro de que deseas dar por finalizado tu pedido?")) {
            $.ajax({
                url: 'carrito_operaciones.php',
                type: 'POST',
                data: { accion: 'finalizar', id: idPedido },
                success: function(respuesta) {
                    if (respuesta.trim() === "ok") {
                        $('#paso-2').hide();
                        $('#indicador-p1').parent().hide(); 
                        $('#pantalla-exito').fadeIn(400);
                    } else {
                        alert("Hubo un percance al finalizar el pedido.");
                    }
                }
            });
        }
    }
    var idDetallePorEliminar = null;

function eliminarProductoAjax(idDetalle) {
    // 1. Guardamos el ID del producto que el usuario seleccionó
    idDetallePorEliminar = idDetalle;
    
    // 2. Mostramos la modal elegante con flexbox
    var modal = document.getElementById('manty-modal-confirmacion');
    modal.style.display = 'flex';
}

// Evento para el botón CANCELAR (Conservar producto)
document.getElementById('btn-cancelar-modal').addEventListener('click', function() {
    var modal = document.getElementById('manty-modal-confirmacion');
    modal.style.display = 'none';
    idDetallePorEliminar = null; // Limpiamos la variable
});

// Evento para el botón CONFIRMAR (Proceder con la eliminación vía AJAX)
document.getElementById('btn-confirmar-modal').addEventListener('click', function() {
    if (idDetallePorEliminar !== null) {
        var modal = document.getElementById('manty-modal-confirmacion');
        modal.style.display = 'none'; // Ocultamos la modal de inmediato

        $.ajax({
            url: 'carrito_operaciones.php',
            type: 'POST',
            data: { accion: 'delete', id: idDetallePorEliminar },
            success: function(respuesta) {
                try {
                    var json = JSON.parse(respuesta);
                    if (json.status === "ok") {
                        // Animación de salida de la fila del producto
                        $('#fila-p1-' + idDetallePorEliminar).fadeOut(400, function() {
                            $(this).remove();
                            
                            // Si ya no quedan productos, mostramos la pantalla de carrito vacío
                            if ($('.input-cantidad-global').length === 0) {
                                $('#contenedor-principal-carrito').html(`
                                    <div style="text-align: center; background:#fff; padding: 50px; border-radius:8px; box-shadow:0 4px 15px rgba(0,0,0,0.05);">
                                        <span style="font-size: 60px;">🛒</span>
                                        <h3 style="margin: 20px 0 10px 0; color: #111;">Tu carrito está vacío</h3>
                                        <p style="color: #777; margin-bottom: 25px;">¡Explora nuestra tienda y añade tus prendas favoritas!</p>
                                        <a href="index.php" style="background: #111; color: #fff; text-decoration: none; padding: 12px 25px; border-radius: 4px; font-weight: bold; font-size: 14px;">Ir a la tienda</a>
                                    </div>
                                `);
                            }
                        });
                        // Actualizamos el subtotal reflejado matemáticamente en el Front
                        $('.total-pedido-global').text(formatearMoneda(json.total));
                    } else {
                        alert("Error al remover el artículo.");
                    }
                } catch(e) {
                    console.error("Error al parsear JSON:", e, respuesta);
                }
                idDetallePorEliminar = null; // Reseteamos la variable de seguridad
            },
            error: function(err) {
                console.error("Error en la petición de borrado:", err);
                idDetallePorEliminar = null;
            }
        });
    }
});
</script>
</body>
</html>