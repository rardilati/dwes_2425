<?php

/**
 * Modelo: model.calcular.php
 * Descripción: Calculos
 */

/// Obtener los valores del formulario
$valor1 = $_POST['vi'];//velocidad (m/s)
$valor2 = $_POST['al'];//grados


// Constante de la gravedad (m/s^2)
$g = 9.8;



// Convertir ángulo a radianes
$anguloRadianes = $valor2 * (M_PI / 180);

$velHorizontal = $valor1 * cos($anguloRadianes); // Velocidad horizontal
$velVertical = $valor1 * sin($anguloRadianes); // Velocidad vertical

// Tiempo total de vuelo
$tempVuelo = (2 * $velVertical) / $g;

// Alcance máximo
$alcanceMax = (pow($valor1, 2) * sin(2 * $anguloRadianes)) / $g;

// Altura máxima
$alturaMax = ($velVertical ** 2) / (2 * $g);


$velHorizontal = number_format($velHorizontal, 2, ',', '.');
$velVertical = number_format($velVertical,2,',', '.');
$anguloRadianes = number_format($anguloRadianes, 4);
$alcanceMax = number_format($alcanceMax, 2,',', '.');
$alturaMax = number_format($alturaMax, 2,',', '.');
$tempVuelo = number_format($tempVuelo, 2,',', '.');



