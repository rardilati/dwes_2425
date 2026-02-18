<?php 

/*
    Descomprimir

    La clase ZipArchive permite crear archivos comprimidos en formato Zip

    Proceso:
    - Crear archivo Zip
    - Añadir
    - Cerrar archivo

*/


    // Nombre del archivo zip
    $zipFile = 'files.zip';

    // Crear objeto ZipArchive
    $zip = new ZipArchive();

    // Crear archivo zip
    if ($zip->open($zipFile) === FALSE) {
        echo 'Error al crear el archivo ZIP';
        exit();
    }
    
    // Extraer archivos del archivo zip
    $zip->extractTo('files');

    // Cerrar archivo zip
    $zip->close();

    // Mensaje de éxito
    echo 'Archivo ZIP creado con éxito';