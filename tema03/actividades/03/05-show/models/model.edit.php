<?php
/*
    Modelo: model.edit.php

    Descripcion: Edita un elemento de la lista

    Método GET:
    - id del alumno que se desea editar

*/

#Cargo id del libro que voy a editar
$id = $_GET['id'];

#Cargar la tabla libros
$libros = get_tabla_libros();

#Buscar id en la tabla libros y devuelve indice.
$indice_editar = buscar_tabla($libros, 'id', $id);


#Validar la busqueda
if ($indice_editar === false) {

    
    echo "ERROR: libro no encontrado";
    exit();
    
}

#Creo el array registro solo con los detalles del libro
$registro = $libros[$indice_editar];

//print_r($registro);
//exit();