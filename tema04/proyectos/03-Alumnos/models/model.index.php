<?php 

/*
    Modelo: model.index.php 
    Descripcion: genera array objetos de la clase alumnos

*/




#Creo un objeto de la clase tabla alumnos
$obj_tabla_alumnos = new Class_tabla_alumnos();


#Cargo tabla de curso
$curso = $obj_tabla_alumnos ->getCursos();

#Cargo tabla de asignaturas
$asignaturas = $obj_tabla_alumnos ->getAsignaturas();

#Relleno el array de objetos
$obj_tabla_alumnos -> getDatos();


#Obtener tabla de articulos
$array_alumnos = $obj_tabla_alumnos ->getTabla();


