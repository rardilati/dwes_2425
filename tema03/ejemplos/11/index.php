<?php

/**
 * Ejemplo
 * 
 * Array de tipo indexado o escalar
 * 
 * sólo un índice numérico
 */

 //$numeros = array(3,4,7,9);
 $numeros = [3,4,7,9]; //array tipo indexado

 //Mostrar Array
 //print_r($numeros);
 foreach ($numeros as $valor) {
    echo $valor;
    echo"<BR>";
 }
 echo"<BR>";
 echo"<BR>";

 foreach ($numeros as $i => $valor) {
    echo $valor;
    echo"<BR>";
 }
 echo"<BR>";
 echo"<BR>";

 foreach ($numeros as $i => $valor) {
    echo "[$i] = $valor";
    echo"<BR>";
 }