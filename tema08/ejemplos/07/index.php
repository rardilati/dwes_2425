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

$lineas = [];

//Recorro el archivo linea por linea
while(!feof($archivo)){
    $lineas = fgets($archivo);
    
}

fclose($archivo);

echo '<pre>';
print_r($lineas);
echo '<pre>';

