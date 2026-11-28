<?php
session_start();
// Si el cliente ya está logueado, lo mandamos directo al index público
if (isset($_SESSION['cliente_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="administrador/imagenes/mantybkn.png">
    <title>Manty Street</title>
</head>
<body style="margin:0; background:#f9f9f9; font-family:Arial, sans-serif;">

    <?php include "header.php"; ?>

    <div style="max-width: 450px; margin: 60px auto; background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); box-sizing: border-box;">
        
        <h2 style="text-align: center; color: #111; margin-bottom: 25px; letter-spacing: 1px;">INICIAR SESIÓN</h2>
        
        <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; margin-bottom: 20px; text-align: center; font-size: 14px; border: 1px solid #f5c6cb;">
                Por favor, llena todos los campos obligatorios.
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error']) && $_GET['error'] == 2): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; margin-bottom: 20px; text-align: center; font-size: 14px; border: 1px solid #f5c6cb;">
                El correo o la contraseña son incorrectos. Inténtalo de nuevo.
            </div>
        <?php endif; ?>

        <form action="valida_cliente.php" method="POST">
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: #555; font-size: 14px; font-weight: bold;">Correo Electrónico:</label>
                <input type="email" name="correo" required style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-size: 15px;">
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; margin-bottom: 8px; color: #555; font-size: 14px; font-weight: bold;">Contraseña:</label>
                <input type="password" name="password" required style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-size: 15px;">
            </div>

            <button type="submit" style="width: 100%; background: #111; color: #fff; border: none; padding: 14px; border-radius: 4px; font-size: 16px; font-weight: bold; cursor: pointer; transition: background 0.2s;">
                Ingresar
            </button>
        </form>

        <div style="margin-top: 30px; border-top: 1px solid #eee; padding-top: 25px; text-align: center;">
            <p style="color: #666; font-size: 14px; margin-bottom: 15px;">¿Eres nuevo en Manty?</p>
            <a href="registro.php" style="color: #28a745; font-weight: bold; text-decoration: none; font-size: 15px;">Crea una cuenta</a>
        </div>
    </div>

</body>
</html>