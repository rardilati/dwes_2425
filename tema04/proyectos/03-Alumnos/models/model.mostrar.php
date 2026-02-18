<?php
    /*
        Modelo: model.show.php
        Descripción: Muestra formulario con los detalles  de un alumno

       
    */

// Cargo el indice del alumno que se va a editar
$indice =$_GET['indice'];

// Creo un objeto de la clase que gestiona la tabla de alumnos
$obj_tabla_alumnos = new Class_tabla_alumnos();


// Cargo todos los alumnos en la tabla
$tablaAlumnos->getDatos();  // Método que carga los datos de alumnos desde el origen (BD, archivo, etc.)


 #Obtener el objeto de alumno correspondiente a ese indice
 $alumno = $obj_tabla_alumnos->read($indice);



    
