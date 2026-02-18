<?php

    /*
        Modelo: model.ordenar.php
        Descripción: ordena los alumnos por algún criterio

        Parametros:
        - criterio: el numero que identifica la posicion de la columna en la tabla alumnos

    */

    # Símbolo monetario local
    setlocale(LC_MONETARY,"es_ES");

    # Obtener el criterio de ordenacion
    $criterio = $_GET['criterio'];

    # Creo un objeto de la clase tabla alumnos
    $tabla_alumnos = new Class_tabla_alumnos();

    # Ejecutoel método order() y devuelvo un objeto de la clase mysqli_result
    $alumnos = $tabla_alumnos->order($criterio);

    
