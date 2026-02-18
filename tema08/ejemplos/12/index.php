<?php

    /*
        Operaciones básicas de archivos y directorios:

        - chdir: Cambia el directorio actual
        - chroot: Cambia el directorio raíz
        - closedir: Cierra un directorio abierto
        - dir: Abre un directorio
        - getcwd: Devuelve el directorio actual
        - opendir: Abre un directorio
        - readdir: Lee un directorio
        - rewinddir: Reinicia el puntero de un directorio
        - scandir: Devuelve un array con los elementos de un directorio
    */

    // Directorio actual
    echo 'Directorio actual:' . getcwd() . '<br>';

    //ver contenido del directorio files
    $files = scandir('files', 0);

    //muestro el contenido
    echo '<pre>';
    print_r($files);
    echo '<pre>';


    foreach($files as $file){
        //muestro los ficheros y carpetas del directorio distinguiendo entre ficheros y carpetas
        if(is_dir('files/' . $file)){
        echo "Directorio: $file " . "<br>";
        }else{
            echo "Fichero: $file<br>";
        }
    }
