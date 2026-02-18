<?php 

/*

    Concepto de herencias

*/

include 'class/class.producto.php';

$producto = new class_producto(
        1,
        'La tormenta',
        20.45,
        'Manuel',
        'Duarte'

);

$libro = new class_libro(
        
        2,
        'Suiza',
        20.45,
        'Maria',
        'Lopez',
        300,
        "No lo sé"

);

var_dump($producto);
echo"<BR>";
var_dump($libro);
echo $libro->getResumen();
