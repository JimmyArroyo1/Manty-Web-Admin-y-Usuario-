<?php
// Aseguramos que la sesión esté activa para poder leer el nombre del usuario
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Obtenemos el nombre del usuario logueado o un indicador si no se encuentra
$nombreBarra = isset($_SESSION['nombreUser']) ? $_SESSION['nombreUser'] : 'Usuario';
?>

<style>
    .barra-navegacion {
        background-color: #013B36;
        padding: 0 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        height: 60px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        
        /* CAMBIO SOLICITADO: Fijar la barra arriba al hacer scroll */
        position: -webkit-sticky; /* Soporte para navegadores Safari */
        position: sticky;
        top: 0;
        z-index: 1000; /* Asegura que se dibuje por encima de tablas, imágenes y botones */
    }
    .menu-izquierda, .menu-derecha {
        display: flex;
        align-items: center;
        gap: 20px;
    }
    .barra-navegacion a {
        color: #ecf0f1;
        text-decoration: none;
        font-weight: bold;
        font-family: Arial, sans-serif;
        font-size: 14px;
        transition: color 0.3s;
    }
    .barra-navegacion a:hover {
        color: #3498db;
    }
    .usuario-etiqueta {
        color: #2ecc71;
        font-family: Arial, sans-serif;
        font-weight: bold;
        font-size: 14px;
        margin-right: 10px;
    }
    .btn-salir-menu {
        color: #e74c3c !important;
    }
    .btn-salir-menu:hover {
        color: #c0392b !important;
    }
</style>

<nav class="barra-navegacion">
    <div class="menu-izquierda">
        <a href="bienvenido.php">INICIO</a>
        <a href="empleados_lista.php">EMPLEADOS</a>
        <a href="productos_lista.php">PRODUCTOS</a>
        <a href="clientes_lista.php">CLIENTES</a>
        <a href="promociones_lista.php">PROMOCIONES</a>
        <a href="pedidos_lista.php">PEDIDOS</a>
    </div>

    <div class="menu-derecha">
        <span class="usuario-etiqueta">BIENVENIDO, <?php echo htmlspecialchars(strtoupper($nombreBarra)); ?></span>
        <a href="javascript:void(0);" onclick="confirmarSalidaGlobal();" class="btn-salir-menu">CERRAR SESIÓN</a>
    </div>
</nav>

<script>
function confirmarSalidaGlobal() {
    if (confirm("¿Estás seguro de que deseas cerrar sesión y volver al inicio?")) {
        $.ajax({
            url: 'bienvenido.php',
            type: 'POST',
            data: { accion: 'logout' },
            success: function(respuesta) {
                if (respuesta.trim() === "ok") {
                    window.location.href = "index.php";
                } else {
                    alert("Ocurrió un error inesperado al cerrar sesión.");
                }
            },
            error: function() {
                alert("Error: No se pudo conectar con el servidor.");
            }
        });
    }
}
</script>