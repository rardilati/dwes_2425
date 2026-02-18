<?php 


/*
    Libreria proyecto 3.1 Crud Alumnos
*/

#Obtiene la tabla alumnos
function get_tabla_alumnos():array{
    $tabla = [
        [

            'id'=> '1',
            'nombre'  => 'Raquel',
            'poblacion' => 'Ubrique',
            'curso' => '2DAW'
    
        ],
        [
    
            'id'=> '2',
            'nombre'  => 'Roberto',
            'poblacion' => 'Villamartin',
            'curso' => '2DAW'
    
        ],
        [
    
            'id'=> '3',
            'nombre'  => 'Pablo',
            'poblacion' => 'Ubrique',
            'curso' => '2DAW'
    
        ],
        [
    
            'id'=> '4',
            'nombre'  => 'David',
            'poblacion' => 'Ubrique',
            'curso' => '2DAW'
    
        ]

    ];
    return $tabla;
}