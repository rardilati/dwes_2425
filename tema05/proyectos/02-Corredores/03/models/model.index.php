<?php

    /*
        Modelo: model.index.php
        Descripción: muestra los corredores

    */

    # Símbolo monetario local
    setlocale(LC_MONETARY,"es_ES");

    # Creo un objeto de la clase tabla corredores
    $tabla_corredores = new Class_tabla_corredores(
            'localhost',
            'root',
            '',
            'maratoon' );

    # Cargo tabla de corredores
    $corredores = $tabla_corredores->getCorredores();

    
