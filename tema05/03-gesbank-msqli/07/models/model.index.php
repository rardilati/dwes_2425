<?php

    /*
        Modelo: model.index.php
        Descripción: muestra los detalles de clientes

    */

    # Símbolo monetario local
    setlocale(LC_MONETARY,"es_ES");

    # Creo un objeto de la clase tabla alumnos
    $conexion = new Class_tabla_clientes();

    # Cargo tabla de alumnos
    $stmt_clientes = $conexion->getClientes();

    
