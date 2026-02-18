<?php

/*
    Leer archivo como array

    - file():lee un archivo linea por linea
*/

$archivo = fopen('archivo.txt','r');


//valido si ell archivo se abrió correctamente
if(!$archivo){
    die('No se pudo abrir el archivo');
}


//Recorro el archivo linea por linea
while(!feof($archivo)){
    $linea = fgets($archivo);
    echo $linea . '<br>';
}

fclose($archivo);


