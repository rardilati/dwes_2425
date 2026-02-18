<?php
/**
 * Ejemplo
 * Mostrar los numeros del 1 al 10
 */

 /*
 Una manera:
 for( $i = 1; $i <= 10; $i++ ){
    echo $i;
    echo"<BR>";
 }
 */
// Otra manera
 $i = 1;
 for( ; $i <= 10; $i++ ){
    echo $i;
    echo"<BR>";
 }
 echo"<BR>";
 echo"<BR>";
 //otra manera
 $i = 1;
 for(;;  ){
    if($i>10){
        break;
    }
    echo $i;
    echo"<BR>";
    $i++;
 }