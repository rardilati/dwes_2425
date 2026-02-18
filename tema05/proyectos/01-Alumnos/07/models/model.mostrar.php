<?php

    /*
        modelo: model.mostrar.php
        descripción: carga los datos del alumno que deseo actualizar

        Método GET:

            - id de la tabla en la que se encuentra el alumno
    */

    # Cargamos el id del alumno
    $id = $_GET['id'];

    # Creo un objeto de la clase tabla de alumno
    $tabla_alumnos = new Class_tabla_alumnos();

    #  Cargo los datos de los alumnoss
    $tabla_alumnos->getAlumnos();
    
    
    $curso = $tabla_alumnos->getCursos();

    # Obtener el objeto de la clase alumno correspondiente a ese id
    $alumno = $tabla_alumnos->read($id);

   
   
