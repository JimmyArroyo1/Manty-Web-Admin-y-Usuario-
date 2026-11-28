<?php
session_start();

// REQUERIMIENTO: Validación de sesión obligatoria (Si no hay sesión, expulsa a index.php)
if (!isset($_SESSION['nombreUser']) || empty($_SESSION['nombreUser'])) {
    header("Location: index.php");
    exit();
}

require "funciones/conecta.php";
$con = conecta(); 

// Consulta para listar los empleados no eliminados
$sql = "SELECT * FROM employer WHERE eliminado = 0";
$res = $con->query($sql);
$num = $res->num_rows;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Empleados</title>
    <script src="js/jquery-3.3.1.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; margin: 0; padding: 0; }
        .contenido-principal { padding: 20px; display: flex; justify-content: center; }
        
        /* Contenedor adaptado al tamaño de la tabla */
        .contenedor-tabla { 
            background: white; 
            padding: 20px; 
            border-radius: 8px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
            width: max-content; /* Se acopla al tamaño de la tabla */
            max-width: 95vw; /* Evita que se salga de pantallas muy pequeñas */
            overflow-x: auto; /* Agrega scroll horizontal si la pantalla es menor que la tabla */
        }
        
        .encabezado-lista { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 10px; gap: 40px; }
        .btn-registro { display: inline-block; background-color: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; transition: background 0.3s; white-space: nowrap; }
        .btn-registro:hover { background-color: #218838; }
        
        /* OPTIMIZACIÓN SOLICITADA: Ajuste estricto a las dimensiones de la información */
        table { 
            width: max-content; /* La tabla mide exactamente lo que mida su contenido */
            border-collapse: collapse; 
            margin-top: 20px; 
        }
        
        th, td { 
            padding: 12px 20px; 
            border: 1px solid #ddd; 
            text-align: left; 
            white-space: nowrap; /* Impide saltos de línea raros en correos o nombres largos */
        }
        
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #f1f1f1; }
        .acciones-celda { display: flex; gap: 8px; }
        .btn-accion { display: inline-block; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 12px; font-weight: bold; text-align: center; border: none; cursor: pointer; color: white; white-space: nowrap; }
        .btn-detalle { background-color: #2196F3; }
        .btn-detalle:hover { background-color: #0b7dda; }
        .btn-editar { background-color: #ff9800; }
        .btn-editar:hover { background-color: #e68a00; }
        .btn-eliminar { background-color: #f44336; }
        .btn-eliminar:hover { background-color: #da190b; }
    </style>
</head>
<body>

    <?php include("menu.php"); ?>

    <div class="contenido-principal">
        <div class="contenedor-tabla">
            <div class="encabezado-lista">
                <h2 style="margin: 0;">Listado de Empleados (<?php echo $num; ?>)</h2>
                <a href="empleados_alta.php" class="btn-registro">Crear Nuevo Registro</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre Completo</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Nombre del Archivo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($row = $res->fetch_array()) {
                        $id       = $row["id"];
                        $nombre   = $row["nombre"].' '.$row["apellidos"];
                        $correo   = $row["correo"];
                        $rol_num  = $row["rol"]; 
                        $archivo  = $row["archivo"];
                        $rol_etiqueta = ($rol_num == 1) ? "Administrador" : "Empleado";

                        echo "<tr>
                                <td>$id</td>
                                <td>" . htmlspecialchars($nombre) . "</td>
                                <td>" . htmlspecialchars($correo) . "</td>
                                <td>$rol_etiqueta ($rol_num)</td>
                                <td>" . htmlspecialchars($archivo) . "</td>
                                <td class='acciones-celda'>
                                    <a href='empleados_detalle.php?id=$id' class='btn-accion btn-detalle'>VER DETALLE</a>
                                    <a href='empleados_editar.php?id=$id' class='btn-accion btn-editar'>EDITAR</a>
                                    <button class='btn-accion btn-eliminar' onclick='confirmarEliminacion($id);'>ELIMINAR</button>
                                </td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Ventana de confirmación Javascript para eliminar registros
        function confirmarEliminacion(id) {
            if (confirm("¿Estás seguro de que deseas eliminar este registro?")) {
                window.location.href = "empleados_elimina.php?id=" + id;
            }
        }
    </script>
</body>
</html>