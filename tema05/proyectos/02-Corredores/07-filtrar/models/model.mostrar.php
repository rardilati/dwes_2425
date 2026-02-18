<?php

    /*
        modelo: model.mostrar.php
        descripción: carga los datos del corredor que deseo actualizar

        Método GET:

            - id de la tabla en la que se encuentra el corredor
    */

    # Cargamos el id del corredor
    $id = $_GET['id'];

    # Creo un objeto de la clase tabla de corredores
    $tabla_corredores = new Class_tabla_corredores();

    #  Cargo los datos de los corredores
    $tabla_corredores->getCorredores();
    
    
   # Cargo tabla de categorias
    $categorias = $tabla_corredores->getCategorias();

    # Cargo tabla de categorias
    $clubs = $tabla_corredores->getClubs();

    # Obtener el objeto de la clase corredor correspondiente a ese id
    $corredor = $tabla_corredores->read($id);

   
   
