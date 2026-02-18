<?php


/**
 * Ejemplo3
 * Calificación de una nota de 0 a 10
 * Mostrara: deficiente, insuficiente, suficiente, bien, notable 
 * o sobresaliente.
 */

$a = 3;

if ($a == 1 or $a == 2) {

    echo "deficiente";

} else if ($a == 3) {

    echo "insuficiente";

} else if ($a == 4 or $a == 5) {

    echo "suficiente";

} else if ($a == 6) {

    echo "bien";

} else if ($a == 7 or $a == 8) {

    echo "notable";

} else if ($a == 9 or $a == 10) {

    echo "sobresaliente";

}

echo "<BR>";
echo "<BR>";

/**
 * Ejemplo3.1
 * Calificación de una nota de 0 a 10
 * Mostrara: deficiente, insuficiente, suficiente, bien, notable 
 * o sobresaliente.
 * Calificación de una nota de 0 a 10
 * Mostrara: menor de cero o mayor que 10 que muestre calificacion no permitida.
 */

$a = 6.5;
if ($a < 0) {

    echo "Calificacion no permitida";

} else if ($a < 2) {

    echo "Deficiente";

} else if ($a < 5) {

    echo "Insuficiente";

} else if ($a < 6) {

    echo "Suficiente";

} else if ($a < 7) {

    echo "Bien";
} else if ($a < 9) {

    echo "Notable";

} else if ($a <= 10) {

    echo "Sobresaliente";

} else {

    echo "Calificacion no permitida";

}


echo "<BR>";
echo "<BR>";