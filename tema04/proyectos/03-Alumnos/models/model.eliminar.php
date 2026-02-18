<?php 

/*
    Modelo: model.eliminar.php 
    Descripcion: elimina un alumno de la tabla

    Método GET:
    - indice : de la tabla donde se encuentra el alumno que voy a eliminar 

*/

#Cargamos el indice del alumno
$indice =$_GET['indice'];

#Creo un objeto de la clase tabla de alumnos
$obj_tabla_alumnos = new Class_tabla_alumnos();

#Cargo los datos de alumno
$obj_tabla_alumnos->getDatos();


#Cargo el array de cursos
$curso = $obj_tabla_alumnos->getCursos();


#Obtener el objeto de alumno correspondiente a ese indice
$obj_tabla_alumnos->delete($indice);

#Obtener la tabla de alumnos actualizadas para la vista
$array_alumnos = $obj_tabla_alumnos->getTabla();



