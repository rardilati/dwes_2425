<?php 

/**
 * Funciones Actividad 3.3 Añadir Libro
 */

function  get_tabla_libros():array {

    $tabla =[
    [

        'id'=> '1',
        'titulo'  => 'El principito',
        'autor' => 'Antoine de Saint-Exupéry',
        'editorial' => 'Salamandra',
        'genero' => 'Fábula',
        'precio' => '10.75'

    ],
    [

        'id'=> '2',
        'titulo'  => 'El mapa de los anhelos',
        'autor' => 'Alice Kellen',
        'editorial' => 'Planeta',
        'genero' => 'Romance',
        'precio' => '16.50'

    ],
    [

        'id'=> '3',
        'titulo'  => 'La ciudad de vapor',
        'autor' => 'Carlos Ruiz Zafón',
        'editorial' => 'Planeta',
        'genero' => 'Ficción',
        'precio' => '20.00'

    ],
    [

        'id'=> '4',
       'titulo'  => 'El poder del ahora',
        'autor' => 'Eckhart Tolle',
        'editorial' => 'Debolsillo',
        'genero' => 'Autoayuda',
        'precio' => '11.50'
    ]

];
    return $tabla;	

}

function buscar_tabla($tabla, $columna, $valor){
    $columna_id = array_column($tabla, $columna);
    $indice = array_search($valor, $columna_id);
    return $indice;
}