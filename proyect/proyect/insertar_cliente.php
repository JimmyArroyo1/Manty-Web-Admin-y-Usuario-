<?php
session_start();
// Asegúrate de que la ruta hacia tu archivo de conexión sea la correcta.
require "administrador/funciones/conecta.php";
$con = conecta();

// 1. Recibir los datos enviados por el formulario POST y limpiar espacios en blanco
$nombre    = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
$apellidos = isset($_POST['apellidos']) ? trim($_POST['apellidos']) : '';
$correo    = isset($_POST['correo']) ? trim($_POST['correo']) : '';
$password  = isset($_POST['password']) ? trim($_POST['password']) : '';

// 2. Validar del lado del servidor que ningún campo obligatorio viaje vacío
if (empty($nombre) || empty($apellidos) || empty($correo) || empty($password)) {
    header("Location: registro.php?error=campos");
    exit();
}

// 3. Verificar si el correo electrónico ya existe en la base de datos
$sql_check = "SELECT id FROM clientes WHERE correo = '$correo' AND eliminado = 0 LIMIT 1";
$res_check = $con->query($sql_check);

if ($res_check && $res_check->num_rows > 0) {
    // Si el correo ya existe, regresamos al usuario con un aviso
    header("Location: registro.php?error=repetido");
    exit();
}

// 4. Encriptar la contraseña utilizando MD5
$password_enc = md5($password);

// 5. Insertar el nuevo registro en la tabla de clientes
// SOLUCIÓN AL ERROR: Eliminamos 'status' de la lista de campos.
// RECUERDA: 'contrasena' debe ser el nombre real de tu columna en phpMyAdmin.
$sql_insert = "INSERT INTO clientes (nombre, apellidos, correo, contrasena, eliminado) 
               VALUES ('$nombre', '$apellidos', '$correo', '$password_enc', 0)";

if ($con->query($sql_insert)) {
    // Guardar el ID auto-incremental generado por MySQL
    $nuevo_id = $con->insert_id;
    
    // LOGUEO AUTOMÁTICO: Creamos las variables de sesión para que ya entre con su cuenta activa
    $_SESSION['cliente_id'] = $nuevo_id;
    $_SESSION['cliente_nombre'] = $nombre . " " . $apellidos;
    
    // Redireccionar al cliente directo a la página de inicio (Tienda pública)
    header("Location: index.php");
    exit();
} else {
    // Si la consulta SQL falla por cualquier otro problema estructural
    header("Location: registro.php?error=sql");
    exit();
}
?>