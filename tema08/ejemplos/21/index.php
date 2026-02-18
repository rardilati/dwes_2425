<?php 

/*
    Crerar archivo comprimido con la clase ZipArchive

    La clase ZipArchive permite crear archivos comprimidos en formato Zip

    Proceso:
    - Crear archivo Zip
    - Añadir
    - Cerrar archivo

*/

$zipFile = 'files.zip';

$zip = new ZipArchive();

if($zip->open($zipFile, ZipArchive::CREATE) === FALSE){

    echo 'Error al crear archivo ZIP';
    exit();
}

$files = glob('files/*');

//recorro todo el array
foreach($files as $file){
    $zip->addFile($file, basename($file));
}

$zip->close();