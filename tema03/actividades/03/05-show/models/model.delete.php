<?php
/*
    Modelo: model.delete.php

    Descripcion: Elimina un elemento de la lista

    Método GET:
    - id del libro que se desea eliminar

*/

#Cargo id
$id = $_GET['id'];

#Cargar la tabla libros
$libros = get_tabla_libros();

#Buscar id en la tabla libros y devuelve indice.
$indice_eliminar = buscar_tabla($libros, 'id', $id);


#Validar la busqueda
if ($indice_eliminar !== false) {

    #Eliminar libro
    unset($libros[$indice_eliminar]);


}else{
    
    echo "ERROR: libro no encontrado";
    exit();
    
}
