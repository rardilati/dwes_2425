<?php

    /*

        Modelo:  model.update.php
        Descripción: actauliza los detalles de un alumno

        Metodo Post:
        id
        titulo
        autor
        editorial
        genero
        precio
        
        Metodo GET:
            - id
    */

    # Extraemos los valores del formulario
    $id=$_POST['id'];
    $titulo=$_POST['titulo'];
    $autor=$_POST['autor'];
    $editorial=$_POST['editorial'];
    $genero=$_POST['genero'];
    $precio=$_POST['precio'];

    #  Extraemos el id del libro
    $id_editar = $_GET['id'];

   #Cargar la tabla
    $libros = get_tabla_libros();

    # Obtenemos el índice de la tabla donde se encuentra ese libro
    $indice_editar = buscar_tabla($libros, 'id', $id_editar);

    # Creo un array asociativo con los detalles actualizados del libro
    $registro = [
        'id' => $id,
        'titulo' => $titulo,
        'autor' => $autor,
        'editorial' => $editorial,
        'genero' => $genero,
        'precio' => $precio
    ];

   

    # Actualizo la tabla libros
    $libros[$indice_editar] = $registro;


