<?php

/*
    Operaciones básicas de archivos y directorios

    - chdir
    - chroot
    - closedir
    - dir
    - getcwd - directorio actual
    - opendir
    - readdir
    - rewinddir
    - scandir - lista de archivos y directorios

   
*/

//directorio actual
echo 'Directorio actual: ' . getcwd() . "<br>";

//abrir directorio files
$dir = opendir('files');

//Leer directorio
while ($file =readdir($dir)){
    //determinar si es un archivo
    echo(is_dir('files/' . $file)? 'Carpeta:' : 'Archivo');
    echo $file . "<br>";
}

//Cerrar directorio
closedir($dir);

