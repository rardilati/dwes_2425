<?php

    /*
       Manejo de directorios

       - glob
    */

    // Directorio actual
    echo 'Directorio actual:' . getcwd() . '<br>';

    //ver contenido del directorio files con glob
    $files = glob('files/*.*');

    //muestro el contenido
    echo '<pre>';
    print_r($files);
    echo '<pre>';


    