<?php
// Proyecto/administrador/empleados_verifica_correo.php
require "funciones/conecta.php";
$con = conecta();

// Limpiamos cualquier residuo o eco extraño de otros archivos incluidos
ob_clean(); 

if (isset($_POST['correo'])) {
    $correo = $con->real_escape_string(trim($_POST['correo']));

    // Buscamos coincidencia exacta de correo en usuarios activos
    $sql = "SELECT id FROM employer WHERE correo = '$correo' AND eliminado = 0";
    $res = $con->query($sql);
    
    if ($res && $res->num_rows > 0) {
        echo "existe";
    } else {
        echo "libre";
    }
}
// Detiene el script de golpe para que no devuelva código HTML basura al AJAX
exit(); 
?>