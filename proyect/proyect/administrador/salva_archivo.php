<?php

$archivo_original = $_FILES['archivo']['name'];
$archivo_temporal = $_FILES['archivo']['tmp_name'];

//genera un arreglo para obtener la exension
$arreglo = explode(".", $archivo_original);
$len = count($arreglo);
$pos = $len - 1;
$extension = $arreglo[$pos];

//carpeta para salvar archivos
$dir = "archivos/";

//obtener nombre, encripta conforme el contenido
$nombre_encriptado = md5_file($archivo_temporal);
$nuevo_nombre = "$nombre_encriptado.$extension";

echo "Archivo original: $archivo_original <br>";
echo "Nombre temporal : $archivo_temporal<br>";
echo "Extension: $extension<br>";
echo "Cadena encriptada: $nombre_encriptado<br>";
echo "Nuevo nombre : $nuevo_nombre<br>";

copy($archivo_temporal, $dir.$nuevo_nombre);
?>


