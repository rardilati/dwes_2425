<?php


/**
 * 
 * Funcion is null
 * 
 */

//La variable no está definida
var_dump(value: is_null(value: $var));
echo "<BR>";

//Se asigna la constante NULL
$var = null;
var_dump(value: is_null(value: $var));
echo "<BR>";


//La variable es destruida con unset()

unset($var);
//var_dump(is_null($var));
echo "<BR>";

