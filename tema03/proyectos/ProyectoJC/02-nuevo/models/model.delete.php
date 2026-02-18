<?php
/*
    Modelo: model.delete.php

    Descripcion: Elimina un elemento de la lista

    Método GET:
    - id el alumno que se desea eliminar

*/

#Cargo id
$id = $_GET['id'];

#Cargar la tabla alumnos
$alumnos = get_tabla_alumnos();

#Buscar id en la tabla alumnos y devuelve indice.
$indice_eliminar = buscar_tabla($alumnos, 'id', $id);


#Validar la busqueda
if ($indice_eliminar !== false) {

    #Eliminar Alumno
    unset($alumnos[$indice_eliminar]);


}else{
    
    echo "ERROR: alumno no encontrado";
    exit();
    
}

