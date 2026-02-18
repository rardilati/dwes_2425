<?php 


/*
    Controlador: calculadora.php

    descripcion:realiza los cálculos

*/

#Cargar los datos del formulario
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
switch($operacion)
{
    case 'sumar' : $calc ->sumar();
    break;
    case 'restar' : $calc ->restar();
    break;
    case 'multiplicar' : $calc ->multiplicar();
    break;
    case 'dividir' : $calc ->dividir();
    break;
    case 'potencia' : $calc ->potencia();
    break;
    default: echo 'Operacion no válida';
    break;
    
}

