<?php


/**
 * 
 * Ejercicio 2.1.4
 * 
 * Crear en un script Php que cree dos variables una de tipo float y otra de tipo int.
 * Almacenar en nuevas variables el resultado de la suma, resta, división, producto y potencia. 
 * Mostrar mediante var_dump() las variables con los resultados de las operaciones anteriores.
 * 
 */

$varFloat = 8.5;
$varInt = 2;

$suma = $varFloat + $varInt;
$resta = $varFloat - $varInt;
$division = $varFloat / $varInt;
$producto = $varFloat * $varInt;
$potencia = pow($varFloat, $varInt);
echo "<BR>";

echo "Variable float: ";
var_dump($varFloat);
echo "<BR>";
echo "Variable int: ";
var_dump($varInt);
echo "<BR>";
echo "Resultado suma: ";
var_dump($suma);
echo "<BR>";
echo "Resultado resta: ";
var_dump($resta);
echo "<BR>";
echo "Resultado división: ";
var_dump($division);
echo "<BR>";
echo "Resultado producto: ";
var_dump($producto);
echo "<BR>";
echo "Resultado potencia: ";
var_dump($potencia);

