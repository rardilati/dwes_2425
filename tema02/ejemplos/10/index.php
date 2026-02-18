<?php

/**
 * tipos de variables
 * 
 * 
 */

 # tipo boolean

 $test = true;
 echo "\$text: ";
 var_dump(value: $test);

    echo "<BR>";
 # tipo int 
 $edad = 50;
 echo "\$edad: ";
 var_dump(value: $edad);

    echo "<BR>";
  # tipo float
  $altura = 1.70;
  echo "\$altura: ";
  var_dump(value: $altura);

  #tipo exponencial
  echo "<BR>";

  $distancia = 1.70e4;
  echo "\$distancia: ";
  var_dump(value: $distancia);

  #tipo string ''
  $mensaje= "La distancia recorrida fue de $distancia km";
  echo "\$mensaje:";
  var_dump(value: $mensaje);

  echo "<BR>";

   #tipo string '' con concatenar
   $mensaje= 'La distancia recorrida fue de ' .  $distancia .' km';
   echo "\$mensaje:";
   var_dump(value: $mensaje);

   echo "<BR>";

