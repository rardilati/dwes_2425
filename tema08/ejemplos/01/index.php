<?php

/*
    Ejemplo 1:crear un archivo de texto plano 

    Abrir, escribir y cerrar archivo

*/

$archivo = fopen("archivo.txt", "w");
if(!$archivo){
    echo "Error al abrir el archivo";
    exit;
}

//Escribir
fwrite($archivo,"Hola Mundo\n");
fwrite($archivo,"Este un archivo de texto\n");
fwrite($archivo,"Soy Raquel");

fclose($archivo);

echo "archivo creado";
