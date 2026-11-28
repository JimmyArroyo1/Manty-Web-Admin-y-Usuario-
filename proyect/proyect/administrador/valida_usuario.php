<?php
// valida_usuario.php
session_start();
require "funciones/conecta.php";
$con = conecta();

// Limpia el búfer de salida para garantizar una respuesta AJAX pura
if (ob_get_length()) {
    ob_clean();
}

if (isset($_POST['correo']) && isset($_POST['pass'])) {
    $correo = $con->real_escape_string(trim($_POST['correo']));
    $pass   = md5($_POST['pass']); // Encriptación MD5 estándar

    // Consulta para verificar credenciales y que no esté eliminado
    $sql = "SELECT id, nombre, apellidos FROM employer 
            WHERE correo = '$correo' 
              AND pass = '$pass' 
              AND eliminado = 0";
              
    $res = $con->query($sql);

    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_array();
        
        $_SESSION['idUser']     = $row['id'];
        $_SESSION['nombreUser'] = $row['nombre'] . " " . $row['apellidos'];
        
        echo "existe";
    } else {
        echo "no_existe";
    }
}
exit();
?>