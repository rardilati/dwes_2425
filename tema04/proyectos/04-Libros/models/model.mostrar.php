<?php

/*
    Modelo: model.show.php
    Descripción: Muestra formulario con los detalles 
    no editables de un libro

    Método GET:
        - id libro que se desea mostrar
*/

# Cargo id del libro que voy a editar
$id = $_GET['indice'];

# Creo un objeto de la clase tabla de libros
$obj_tabla_libros = new Class_tabla_libros();


# Cargar la tabla de libros
$obj_tabla_libros->tabla;

# Buscar id en la tabla libros y devuelve índice.
$indice_mostrar = $libros->id;

# Cargo el array de materias - lista desplegable dinámica
$materias = $obj_tabla_libros->getMaterias();

# Cargo el array de etiquetas - lista checbox dinámica
$etiquetas = $obj_tabla_libros->getEtiquetas();

