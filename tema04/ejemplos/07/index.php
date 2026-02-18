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

$producto -> titulo = "La tormenta perfecta";

var_dump($producto);
echo"<BR>";
