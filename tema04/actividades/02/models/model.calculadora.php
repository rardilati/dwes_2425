<?php 


/*
    Controlador: calculadora.php

    descripcion:realiza los cálculos

*/
include 'class/class.calculadora.php';

# Cargar los datos del formulario
$valor1 = $_GET['valor1'];
$valor2 = $_GET['valor2'];
$operacion = $_GET['operacion'];



#Creo objeto calculadora
$calc = new Class_calculadora(
    $valor1,
    $valor2,
    $operacion,
    null
);

#Evaluo la operacion
switch ($operacion) {
    case 'sumar':
        $calc->suma();
        break;
    case 'restar':
        $calc->resta();
        break;
    case 'multiplicar':
        $calc->multiplicacion();
        break;
        case 'dividir':
            $calc->division();
            break;
        case 'potencia':
            $calc->potencia();
            break;
        default:
            echo 'Operación no válida';
            exit;
    
}

#Resultado
$resultado = $calc->getResultado();