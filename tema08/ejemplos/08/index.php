<?php

/*
    Ver los metadatos de un archivo

    - stat: Devuelve información sobre un archivo
*/

//Ruta del archivo
$ruta = 'files/archivo.txt';

//Obtener los metadatos del archivo
$metadatos = stat($ruta);

//mostrar los metadatos
echo '<pre>';
print_r($metadatos);
echo '<pre>';
