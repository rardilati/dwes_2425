<?php 

/*
    Leer fichero csv con los datos de los alumnos de un curso

    Funciones:
    - Crear Fichero csv
    - leer con fgetcsv
    - Cerrar fichero csv

*/



//Creamos el fichero csv
$fichero = fopen('csv/alumnos.csv','rB');

//Leemos los datos de los alumnos
while($alumno = fgetcsv($fichero, 0, ";", '"')){
    echo "<pre>";
    print_r($alumno);
    echo "</pre>";
}

fclose($fichero);