<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type=\"image/png\" href="administrador/imagenes/mantybkn.png">
    <title>Manty - Contacto</title>
    <script src="js/jquery-3.3.1.min.js"></script>
    <script>
        function validarContacto() {
            var nombre   = document.getElementById('nombre').value.trim();
            var correo   = document.getElementById('correo').value.trim();
            var asunto   = document.getElementById('asunto').value.trim();
            var mensaje  = document.getElementById('mensaje_txt').value.trim();
            
            if (nombre === "" || correo === "" || asunto === "" || mensaje === "") {
                alert("Por favor, completa todos los campos del formulario.");
                return false;
            }
            
            // Validación básica de estructura de correo electrónico
            var expresion = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!expresion.test(correo)) {
                alert("Por favor, introduce un correo electrónico válido.");
                return false;
            }
            
            return true; // Permite el envío del formulario si todo está bien
        }
    </script>
</head>
<body style="margin:0; background:#f9f9f9; font-family:Arial, sans-serif;">
    <?php include "header.php"; ?>

    <main style="max-width: 550px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); box-sizing: border-box;">
        <h2 style="text-align: center; margin-top: 0; color:#111; letter-spacing: 1px;">CONTÁCTANOS</h2>
        <p style="text-align: center; color:#777; font-size:14px; margin-bottom:25px;">Escríbenos y nuestro equipo te responderá a la brevedad.</p>
        
        <form action="recibe.php" method="POST" onsubmit="return validarContacto();">
            <label style="display:block; font-weight:bold; margin-bottom:5px; color:#444; font-size: 14px;">Nombre completo:</label>
            <input type="text" id="nombre" name="nombre" style="width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:4px; box-sizing:border-box;">

            <label style="display:block; font-weight:bold; margin-bottom:5px; color:#444; font-size: 14px;">Correo electrónico:</label>
            <input type="email" id="correo" name="correo" style="width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:4px; box-sizing:border-box;">

            <label style="display:block; font-weight:bold; margin-bottom:5px; color:#444; font-size: 14px;">Asunto:</label>
            <input type="text" id="asunto" name="asunto" style="width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:4px; box-sizing:border-box;">

            <label style="display:block; font-weight:bold; margin-bottom:5px; color:#444; font-size: 14px;">Mensaje:</label>
            <textarea id="mensaje_txt" name="mensaje" rows="5" style="width:100%; padding:10px; margin-bottom:20px; border:1px solid #ccc; border-radius:4px; box-sizing:border-box; font-family:Arial, sans-serif; resize: vertical;"></textarea>

            <input type="submit" value="Enviar Mensaje" style="width:100%; background:#111; color:#fff; border:none; padding:12px; font-size:16px; font-weight:bold; border-radius:4px; cursor:pointer; transition: background 0.2s;">
        </form>
    </main>

    <?php include "footer.php"; ?>
</body>
</html>