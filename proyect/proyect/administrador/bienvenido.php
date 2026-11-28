<?php
session_start();

// REQUERIMIENTO 2: Si NO hay sesión abierta, redireccionar hacia index.php
if (!isset($_SESSION['nombreUser']) || empty($_SESSION['nombreUser'])) {
    header("Location: index.php");
    exit();
}

// Bloque de cierre de sesión por AJAX que ya teníamos (se mantiene igual)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'logout') {
    $_SESSION = array();
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
    }
    session_destroy();
    echo "ok";
    exit();
}

$nombreUser = $_SESSION['nombreUser'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Administración</title>
    <script src="js/jquery-3.3.1.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; padding: 20px; }
        .contenedor-bienvenida { max-width: 800px; margin: 50px auto; background: white; padding: 40px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; }
        h1 { color: #2c3e50; margin-bottom: 10px; }
        p { font-size: 18px; color: #555; }
        .btn-logout { display: inline-block; margin-top: 20px; padding: 10px 20px; background-color: #e74c3c; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; border: none; cursor: pointer; font-size: 16px; transition: background 0.3s; }
        .btn-logout:hover { background-color: #c0392b; }
        .encabezado-lista {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 10px;
        }
        .encabezado-lista h2 { margin: 0; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #4CAF50; color: white; text-align: center; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        tr:hover { background-color: #e9f5e9; }
    </style>
    <script>
        function validarCierreSesion() {
            if (confirm("¿Está seguro de que desea cerrar su sesión y regresar al login?")) {
                $.ajax({
                    url: 'bienvenido.php',
                    type: 'POST',
                    data: { accion: 'logout' },
                    success: function(respuesta) {
                        if (respuesta.trim() === "ok") {
                            window.location.href = "index.php";
                        } else {
                            alert("Error al intentar procesar el cierre de sesión.");
                        }
                    },
                    error: function() {
                        alert("Error crítico en el servidor.");
                    }
                });
            }
        }
    </script>
</head>
<body>
    
    <?php include("menu.php"); ?>
    
    <div class="contenedor-bienvenida">
        <h1>Hola, bienvenido al sistema.</h1>
        <p>Has ingresado correctamente como: <strong><?php echo htmlspecialchars($nombreUser); ?></strong></p>
        
        <br>
        <button onclick="validarCierreSesion();" class="btn-logout">Cerrar Sesión</button>
    </div>

</body>
</html>