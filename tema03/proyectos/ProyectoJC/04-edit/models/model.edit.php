<?php
/*
    Modelo: model.edit.php

    Descripcion: Edita un elemento de la lista

    Método GET:
    - id del alumno que se desea editar

*/

#Cargo id del alumno que voy a editar
$id = $_GET['id'];

#Cargar la tabla alumnos
$alumnos = get_tabla_alumnos();

#Buscar id en la tabla alumnos y devuelve indice.
$indice_editar = buscar_tabla_2($alumnos, 'id', $id);


#Validar la busqueda
if ($indice_editar === false) {

    
    echo "ERROR: alumno no encontrado";
    exit();
    
}

#Creo el array registro solo con los detalles del alumno
$registro = $alumnos[$indice_editar];

print_r($registro);
exit();