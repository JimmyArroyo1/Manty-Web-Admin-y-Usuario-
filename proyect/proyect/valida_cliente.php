<?php
session_start();

// Definimos las credenciales de conexión directamente para evitar problemas de Scope de PHP
define("HOST", 'localhost'); //"nombre de la constante" y 'valor de la constante'
define("BD", 'cms_d13');//"Base de datos" y 'nombre de la base'
define("USER_BD", 'root'); //credenciales
define("PASS_BD", '');     //default
//definimos las constantes en mayusq

// Creamos la instancia de conexión de manera directa y segura
$con = new mysqli(HOST, USER_BD, PASS_BD, BD);

// Validamos si la conexión falló por alguna razón técnica
if ($con->connect_error) {
    die("Error crítico de conexión: " . $con->connect_error);
}

// 1. Recibir los datos del formulario de login
$correo   = isset($_POST['correo']) ? trim($_POST['correo']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

if (empty($correo) || empty($password)) {
    header("Location: login.php?error=1");
    exit();
}

// 2. Encriptar la contraseña recibida en MD5 (coincidiendo con tu base de datos)
$password_enc = md5($password);

// 3. CONSULTA DE VERIFICACIÓN
$sql = "SELECT id, nombre, apellidos FROM clientes 
        WHERE correo = '$correo' 
        AND contrasena = '$password_enc' 
        AND eliminado = 0 LIMIT 1";

$res = $con->query($sql);

// 4. Evaluar los resultados del inicio de sesión
if ($res && $res->num_rows > 0) {
    $row = $res->fetch_array();
    
    // Crear las variables de sesión para el Header dinámico
    $_SESSION['cliente_id']     = $row['id'];
    $_SESSION['cliente_nombre'] = $row['nombre'] . " " . $row['apellidos'];
    
    // Redireccionar al cliente logueado exitosamente al index público
    header("Location: index.php");
    exit();
} else {
    // Si los datos son incorrectos, mandamos un error tipo 2
    header("Location: login.php?error=2");
    exit();
}
?>