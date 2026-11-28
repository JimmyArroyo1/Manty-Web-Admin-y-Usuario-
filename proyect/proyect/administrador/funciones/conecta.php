<?php
define("HOST", 'localhost'); //"nombre de la constante" y 'valor de la constante'
define("BD", 'cms_d13');//"Base de datos" y 'nombre de la base'
define("USER_BD", 'root'); //credenciales
define("PASS_BD", '');     //default
//definimos las constantes en mayusq
function conecta(){
    $con = new mysqli(HOST, USER_BD, PASS_BD, BD); 
    return $con;
}
//nueva instancia para establecer la conexion al servidor
//indicamos la base que quiero usar, mysqli en este caso, con sus respectivos parametros
//llamada cms_d13, validamos que el admin ingrese   
//retorna la variable cuando alguien se conecta
//añadir comentarios
//Proyecto/administrador/funciones/conecta.php /////carpetas de direccion dentro de HTDOCS

//una manera de hacer el codigo //NO ME MODIFIQUES EL CODIGO PLOX
?>              