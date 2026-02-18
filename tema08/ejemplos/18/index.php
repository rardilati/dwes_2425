<?php 

/*
    Crear fichero csv con los datos de los alumnos de un curso

    Funciones:
    - Crear Fichero csv
    - Escribir con fputcsv
    - Cerrar fichero csv

*/

//Obtenemos los datos de los alumnos
$alumnos = [
    [
        1,
        'Juan',
        'Pérez García',
        '1DAW',
        'Ubrique'
    ],
    [
        2,
        'María',
        'López Fernández',
        '2DAW',
        'El Bosque'
    ],
    [
         3,
        'Carlos',
        'Martínez Sánchez',
        '1SMR',
        'Villamartin'
    ]
];

//Creamos el fichero csv
$fichero = fopen('csv/alumnos.csv','wB');

//Escribimos en el fichero los datos del alumno
foreach($alumnos as $alumno){
    fputcsv($fichero,$alumno,";",'"');
}

//Cerramos el fichero
fclose($fichero);

echo 'Fichero creado correctamente';