<?php 

/*
    Modelo: model.nuevo.php 
    Descripcion: genera los datos necesarios para añadir nuevo alumno

*/


#Creo un objeto de la clase tabla alumno
$obj_tabla_alumnos = new Class_tabla_alumnos();


#Cargo tabla de cursos
$cursos = $obj_tabla_alumnos ->getCursos();

#Cargo tabla de asignaturas
$asignaturas = $obj_tabla_alumnos ->getAsignaturas();



