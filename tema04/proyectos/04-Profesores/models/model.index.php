<?php

    /*
        Modelo: model.index.php
        Descripción: genera array objetos de la clase profesor
    */


    # Creo un objeto de la clase tabla profesor
    $obj_tabla_profesores = new Class_tabla_profesores();

    # Cargo tabla de especialidades
    $especialidades =  $obj_tabla_profesores ->getEspecialidades();

    # Cargo tabla de asignaturas
    $asignaturas = $obj_tabla_profesores->getAsignaturas();

    # Relleno el array de objetos
    $obj_tabla_profesores->getDatos();

    # Obtener tabla de profesores sin encapsulamiento
    $array_profesores =  $obj_tabla_profesores->tabla;

