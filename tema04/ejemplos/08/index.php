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

//$producto -> titulo = "La tormenta perfecta";
$libro ->muestra_libro(); //Para que se muestre todo, los atributos del padre han de estar protected no private

var_dump($producto);
echo"<BR>";
