<?php

/*
    Leer archivo como array

    - file():lee un archivo y lo almacena en un array
*/

$archivo = file('archivo.txt');

echo '<pre>';
print_r($archivo);
echo '<pre>';

//Muestro solo la ultima linea
echo $archivo [count($archivo)-1];
