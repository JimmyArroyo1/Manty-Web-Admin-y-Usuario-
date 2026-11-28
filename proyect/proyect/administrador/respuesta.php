<?php
$valor = $_REQUEST['valor']; //REQUEST PARA TOMAR METODO POST Y GET
$ban = 0;//bandera
 
if ($valor >=60)
    $ban = 1;
echo $ban; //Respuesta desde el otro archivo
?>