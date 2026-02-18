<?php

/*

Array Asociativo

Define cada elemeneto array con el par clave => valor

*/

$alumno =[
    'id'=> '1',
    'nombre'  => 'Raquel',
    'poblacion' => 'Ubrique',
    'curso' => '2DAW',
];

// echo $alumno['id'];

foreach ($alumno as $i => $valor) {
    echo "[$i]=$valor";
    echo"<BR>";
}