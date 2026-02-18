<?php

/**
 * Modelo: modelMultiplicar.php
 * Descripción: multiplica los valores del formulario
 */


 //print_r($_GET);

 //Cargo en variables
 $valor1 = $_GET['valor1'];
 $valor2 = $_GET['valor2'];

 //Creo variables
 $operacion = "Multiplicar";

 //Realizo los calculos
 $resultado = $valor1 * $valor2;

