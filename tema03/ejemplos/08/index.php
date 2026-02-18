<?php


/**
 * 
 * Ejemplo3 con swith-case
 * 
 *
 */

/*
$calif = 7;

switch ($calif) {
    case 1:
        ($calif < 2);
        echo "Deficiente";
        break;
    case 2:
        ($calif < 5);
        echo "Insuficiente";
        break;
    case 3:
        ($calif < 6);
        echo "Suficiente";
        break;
    case 4:
        ($calif < 7);
        echo "Bien";
        break;
    case 5:
        ($calif < 9);
        echo "Notable";
        break;
    case 6:
        ($calif < 10);
        echo "Sobresaliente";
        break;



}
*/

// Otra manera 
$calif = 7;

switch (true) {
    case ($calif < 0):
        $item = "Calificacion no permitida";
        break;
    case ($calif < 2):
        $item = "Deficiente";
        break;
    case ($calif < 5):
        $item = "Suficiente";
        break;
    case ($calif < 7):
        $item = "Bien";
        break;
    case ($calif < 9):
        $item = "Notable";
        break;
    case ($calif < 10):
        $item = "Sobresaliente";
        break;
    case ($calif <= 10):
        $item = "Calificacion no permitida";
        break;
        default:
        break;
}