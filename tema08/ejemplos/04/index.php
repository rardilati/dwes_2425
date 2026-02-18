<?php

/*
    Leer archivo
    - fread():
*/

$archivo = fopen('archivo.txt', 'r');

if(!$archivo){
    echo 'No se pudo abrir el archivo';
    exit();
}

$contenido = fread($archivo,20);

echo nl2br($contenido);

fclose($archivo);