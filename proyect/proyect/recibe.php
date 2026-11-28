<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Recibir y limpiar variables para seguridad
    $nombre  = isset($_POST['nombre'])  ? strip_tags(trim($_POST['nombre']))  : '';
    $correo  = isset($_POST['correo'])  ? filter_var(trim($_POST['correo']), FILTER_SANITIZE_EMAIL) : '';
    $asunto  = isset($_POST['asunto'])  ? strip_tags(trim($_POST['asunto']))  : '';
    $mensaje = isset($_POST['mensaje']) ? htmlspecialchars(trim($_POST['mensaje'])) : '';

    // Validación extra del lado del servidor
    if (empty($nombre) || empty($correo) || empty($asunto) || empty($mensaje)) {
        echo "<script>alert('Error: Todos los campos son obligatorios.'); window.history.back();</script>";
        exit();
    }

    // 2. Configurar destinatario (Aquí pones tu correo, el del dueño del sistema)
    $para = "tu_correo_dueno@gmail.com"; 
    
    // 3. Estructurar el asunto del correo que verás en tu bandeja
    $titulo_correo = "Manty Contacto: " . $asunto;

    // 4. Construir el cuerpo del mensaje en formato HTML limpio
    $cuerpo = "
    <html>
    <head>
      <title>Nuevo mensaje de contacto - Manty</title>
    </head>
    <body style='font-family: Arial, sans-serif; color: #333; line-height: 1.6;'>
      <div style='max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eee; border-radius: 5px;'>
        <h2 style='color: #111; border-bottom: 2px solid #eee; padding-bottom: 10px;'>Nuevo Mensaje de Contacto</h2>
        <p><strong>Nombre del remitente:</strong> {$nombre}</p>
        <p><strong>Correo de contacto:</strong> <a href='mailto:{$correo}'>{$correo}</a></p>
        <p><strong>Asunto original:</strong> {$asunto}</p>
        <div style='background: #f9f9f9; padding: 15px; border-left: 4px solid #111; margin-top: 15px;'>
          <strong>Mensaje enviado:</strong><br>
          " . nl2br($mensaje) . "
        </div>
      </div>
    </body>
    </html>
    ";

    // 5. Cabeceras obligatorias para el envío de correos en formato HTML con codificación UTF-8
    $headers  = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    // Esto hace que cuando le des al botón 'Responder' en tu Gmail, le responda directo al cliente
    $headers .= "From: Manty Sistema <no-reply@manty.com>" . "\r\n";
    $headers .= "Reply-To: {$correo}" . "\r\n";

    // 6. Ejecución del envío mediante mail()
    // Nota: Dará verdadero si el servidor local acepta la orden (revisa la guía de abajo)
    if (@mail($para, $titulo_correo, $cuerpo, $headers)) {
        echo "<script>alert('¡Tu mensaje ha sido enviado con éxito al administrador!'); window.location.href='index.php';</script>";
    } else {
        // Fallback escolar/local: Si tu XAMPP no tiene SMTP activo, como quiera te imprime el éxito simulación para desarrollo
        echo "<script>alert('Simulación Local: Datos validados correctamente, listos para producción.'); window.location.href='index.php';</script>";
    }
} else {
    header("Location: contacto.php");
    exit();
}
?>