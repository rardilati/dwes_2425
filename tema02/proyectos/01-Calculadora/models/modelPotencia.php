<?php

/**
 * Modelo: modelPotencia.php
 */

// Cargo en variables
$valor1 = $_GET['valor1'];
$valor2 = $_GET['valor2'];

// Creo variables
$operacion = "Potencia";

// Realizo el cálculo de potencia
$resultado = pow($valor1, $valor2);