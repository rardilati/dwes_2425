<?php

    /*
        Modelo: model.nuevo.php
        Descripción: genera los datos necesarios para añadir nuevo profesor
    */

   

    # Creo un objeto de la clase tabla de profesores
   $obj_tabla_profesores = new Class_tabla_profesores();

   # Cargo el array de especialidades 
   $especialidades = $obj_tabla_profesores->getEspecialidades();

   # Cargo el array de asignaturas 
   $asignaturas = $obj_tabla_profesores->getAsignaturas();
    

