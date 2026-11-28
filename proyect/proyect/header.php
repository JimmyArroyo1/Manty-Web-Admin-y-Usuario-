<?php
// Evitamos duplicar session_start() si ya se inició en el index o archivos contenedores
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav style="position: -webkit-sticky; position: sticky; top: 0; z-index: 1000; background: #ffffff; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 100%; border-bottom: 1px solid #eee;">
    
    <div style="max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding: 10px 20px; box-sizing: border-box;">
        
        <div style="flex: 1; display: flex; align-items: center; gap: 10px;">
            <a href="index.php" style="display: flex; align-items: center; text-decoration: none; gap: 10px;">
                <img src="administrador/imagenes/manty03.png" alt="Manty Logo" style="height: 100px; width: auto; object-fit: contain; vertical-align: middle;">
                <span style="font-family: Arial, sans-serif; font-size: 24px; font-weight: bold; letter-spacing: 3px; color: #111111;">
                    MANTY STREET
                </span>
            </a>
        </div>

        <div style="flex: 2; display: flex; justify-content: center; gap: 30px;">
            <a href="index.php" style="font-family: Arial, sans-serif; font-size: 14px; font-weight: bold; color: #333; text-decoration: none; transition: color 0.2s;">Inicio</a>
            <a href="productos.php" style="font-family: Arial, sans-serif; font-size: 14px; font-weight: bold; color: #333; text-decoration: none; transition: color 0.2s;">Productos</a>
            <a href="contacto.php" style="font-family: Arial, sans-serif; font-size: 14px; font-weight: bold; color: #333; text-decoration: none; transition: color 0.2s;">Contacto</a>
        </div>

        <div style="flex: 1; display: flex; justify-content: flex-end; align-items: center; gap: 20px;">
            <?php if (isset($_SESSION['cliente_id'])): ?>
                <a href="carrito.php" style="font-family: Arial, sans-serif; font-size: 14px; color: #333; text-decoration: none; position: relative;">
                    🛒 Carrito
                </a>
                
                <span style="font-family: Arial, sans-serif; font-size: 14px; color: #666; font-weight: bold; max-width: 120px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                    Hola, <?php echo htmlspecialchars(explode(' ', $_SESSION['cliente_nombre'])[0]); ?>
                </span>
                
                <a href="logout.php" style="font-family: Arial, sans-serif; font-size: 13px; background: #dc3545; color: #fff; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-weight: bold; transition: background 0.2s;">
                    Salir
                </a>
            <?php else: ?>
                <a href="login.php" style="font-family: Arial, sans-serif; font-size: 14px; color: #111; text-decoration: none; font-weight: bold; border: 1px solid #111; padding: 8px 16px; border-radius: 4px; transition: all 0.2s;">
                    Iniciar Sesión
                </a>
                
                <a href="registro.php" style="font-family: Arial, sans-serif; font-size: 14px; background: #28a745; color: #fff; text-decoration: none; font-weight: bold; padding: 8px 16px; border-radius: 4px; transition: background 0.2s;">
                    Registrarse
                </a>
            <?php endif; ?>
        </div>

    </div>
</nav>