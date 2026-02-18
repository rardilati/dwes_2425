<?php

/*
    Ver los metadatos de un archivo

    - stat: Devuelve información sobre un archivo
*/

//Ruta del archivo
$ruta = 'files';
$archivo = 'archivo.txt';

$ruta = $ruta . '/' .$archivo;


//Obtener los metadatos del archivo
//devuelve en forma de array
$metadatos = stat($ruta);

//mostrar los metadatos
echo '<pre>';
print_r($metadatos);
echo '<pre>';
