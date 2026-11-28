<?php
// Proyecto/administrador/empleados_detalle.php
session_start();
if (!isset($_SESSION['nombreUser']) || empty($_SESSION['nombreUser'])) {
    header("Location: index.php");
    exit();
}
require "funciones/conecta.php";
$con = conecta();

if (!isset($_REQUEST['id']) || empty($_REQUEST['id'])) {
    header("Location: empleados_lista.php");
    exit();
}

$id = intval($_REQUEST['id']);

$sql = "SELECT * FROM employer WHERE eliminado = 0 AND id = $id";
$res = $con->query($sql);

if ($res->num_rows == 0) {
    echo "<h2>Error: El empleado solicitado no existe.</h2>";
    echo "<a href='empleados_lista.php'>Volver a la lista</a>";
    exit();
}

$row = $res->fetch_array();
$id       = $row["id"];
$nombre   = $row["nombre"].' '.$row["apellidos"];
$correo   = $row["correo"];
$rol_num  = $row["rol"]; 
$archivo  = $row["archivo"]; // Nombre encriptado de la foto

$rol_etiqueta = ($rol_num == 1) ? "Administrador" : "Empleado";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle de Empleado</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; padding: 20px; }
        .contenedor-tabla { max-width: 1000px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; text-align: left; }
        th, td { padding: 12px; border: 1px solid #ddd; }
        th { background-color: #4CAF50; color: white; }
        
        /* Estilo para visualizar la foto del empleado */
        .foto-perfil {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #4CAF50;
            margin: 15px auto;
            display: block;
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        .no-foto {
            width: 150px;
            height: 150px;
            line-height: 150px;
            background-color: #ccc;
            color: #666;
            border-radius: 50%;
            margin: 15px auto;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="contenedor-tabla">
    <h2>Detalle del Empleado</h2>

    <?php if (!empty($archivo) && file_exists("archivos/" . $archivo)): ?>
        <img src="archivos/<?php echo htmlspecialchars($archivo); ?>" alt="Foto de <?php echo htmlspecialchars($nombre); ?>" class="foto-perfil">
    <?php else: ?>
        <div class="no-foto">Sin Foto</div>
    <?php endif; ?>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre Completo</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Nombre del Archivo</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo $id; ?></td>
                <td><?php echo htmlspecialchars($nombre); ?></td>
                <td><?php echo htmlspecialchars($correo); ?></td>
                <td><?php echo "$rol_etiqueta ($rol_num)"; ?></td>
                <td><?php echo htmlspecialchars($archivo); ?></td>
            </tr>
        </tbody>
    </table>
    <br>
    <a href="empleados_lista.php" style="text-decoration: none; font-weight: bold; color: #2196F3;">← Volver al listado</a>
</div>

</body>
</html>