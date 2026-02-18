<?php 

/*
     modelo: model.editar.php 
     descripcion: carga los datos del alumno que deseo actualizar
  
     Metodo GET:
        - indice de la tabla donde se encuentra el alumno
 */


 #Cargamos el indice del alumno
 $indice =$_GET['indice'];

 #Creo un objeto de la clase tabla de alumnos
 $obj_tabla_alumnos = new Class_tabla_alumnos();

 #Cargo los datos del alumno
$obj_tabla_alumnos->getDatos();


 #Cargo el array de cursos
 $cursos = $obj_tabla_alumnos->getCursos();

 #Cargo el array de asignaturas
 $asignaturas = $obj_tabla_alumnos->getAsignaturas();
 

 #Obtener el objeto de alumno correspondiente a ese indice
 $alumno = $obj_tabla_alumnos->read($indice);


