<?php 

#incluir archivo de la clase calculadora
include 'Class/class.claculadora.php';



$calculo = new Class_calculadora(20, 7);

#Mostrar las operaciones
echo "suma: " . $calculo->suma();
echo "<BR>";
echo "suma: " . $calculo->resta();
echo "<BR>";
echo "suma: " . $calculo->multiplicacion();
echo "<BR>";
echo "suma: " . $calculo->division();
echo "<BR>";
echo "suma: " . $calculo->potencia();
echo "<BR>";

