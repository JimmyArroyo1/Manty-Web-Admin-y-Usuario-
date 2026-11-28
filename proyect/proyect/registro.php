<?php
session_start();
// Si el cliente ya inició sesión, no tiene sentido que se registre; lo mandamos al home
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
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <title>Manty Street</title>
    <script src="js/jquery-3.3.1.min.js"></script>
</head>
<body style="margin:0; background:#f9f9f9; font-family:Arial, sans-serif;">

    <?php include "header.php"; ?>

    <div style="max-width: 500px; margin: 50px auto; background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); box-sizing: border-box;">
        
        <h2 style="text-align: center; color: #111; margin-bottom: 10px; letter-spacing: 1px;">CREAR CUENTA</h2>
        <p style="text-align: center; color: #666; font-size: 14px; margin-bottom: 30px;">Regístrate para poder realizar pedidos y gestionar tu carrito.</p>
        
        <?php if (isset($_GET['error'])): ?>
            <?php if ($_GET['error'] == "campos"): ?>
                <div style="background: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; margin-bottom: 20px; font-size: 14px; text-align: center; border: 1px solid #f5c6cb;">
                    Por favor, completa todos los campos obligatorios.
                </div>
            <?php elseif ($_GET['error'] == "repetido"): ?>
                <div style="background: #fff3cd; color: #856404; padding: 12px; border-radius: 4px; margin-bottom: 20px; font-size: 14px; text-align: center; border: 1px solid #ffeeba;">
                    El correo electrónico ya está registrado. Intenta con otro o inicia sesión.
                </div>
            <?php elseif ($_GET['error'] == "sql"): ?>
                <div style="background: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; margin-bottom: 20px; font-size: 14px; text-align: center; border: 1px solid #f5c6cb;">
                    Ocurrió un error interno en el servidor. Inténtalo más tarde.
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <form action="insertar_cliente.php" method="POST" onsubmit="return validarRegistro();">
            
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 6px; color: #555; font-size: 14px; font-weight: bold;">Nombre(s):</label>
                <input type="text" name="nombre" id="nombre" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 6px; color: #555; font-size: 14px; font-weight: bold;">Apellidos:</label>
                <input type="text" name="apellidos" id="apellidos" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 6px; color: #555; font-size: 14px; font-weight: bold;">Correo Electrónico:</label>
                <input type="email" name="correo" id="correo" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 6px; color: #555; font-size: 14px; font-weight: bold;">Contraseña:</label>
                <input type="password" name="password" id="password" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; margin-bottom: 6px; color: #555; font-size: 14px; font-weight: bold;">Confirmar Contraseña:</label>
                <input type="password" id="confirm_password" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                <span id="msg-error" style="color: red; font-size: 12px; display: none; margin-top: 5px;">Las contraseñas no coinciden.</span>
            </div>

            <button type="submit" style="width: 100%; background: #28a745; color: #fff; border: none; padding: 12px; border-radius: 4px; font-size: 16px; font-weight: bold; cursor: pointer; transition: background 0.2s;">
                Registrarme
            </button>
        </form>

        <div style="margin-top: 20px; text-align: center;">
            <p style="color: #666; font-size: 14px;">¿Ya tienes una cuenta? <a href="login.php" style="color: #111; font-weight: bold; text-decoration: underline;">Inicia sesión aquí</a></p>
        </div>

    </div>

    <?php include "footer.php"; ?>

    <script>
    function validarRegistro() {
        var pass = $("#password").val();
        var confirmPass = $("#confirm_password").val();
        
        if (pass !== confirmPass) {
            $("#msg-error").fadeIn();
            return false; // Cancela el envío del formulario
        }
        $("#msg-error").fadeOut();
        return true; // Permite que el formulario viaje a insertar_cliente.php
    }
    </script>
</body>
</html>