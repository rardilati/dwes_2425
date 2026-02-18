<?php

/**
 * Modelo: modelDividir.php
 * Descripción: divide los valores del formulario
 */


 //print_r($_GET);

 //Cargo en variables
 $valor1 = $_GET['valor1'];
 $valor2 = $_GET['valor2'];

 //Creo variables
 $operacion = "Dividir";

 //Realizo los calculos
 $resultado = $valor1 / $valor2;