<?php 

/*
    Inicio de sesion
    Home
    
*/

//Inicio la sesion
session_start();

//Variable para el nombre de la pagina
$pagina = 'Home';

//Guardo el nombre de la página en la sesión    
$_SESSION['nombre'] = $pagina;

//Mostrar el nombre de la pág
echo 'Nombre de la pagina: ' . $_SESSION['nombre'] . '<br>';

//Mostrar el SID de la sesión
echo 'SID: ' . session_id() . '<br>';

//Mostrar el nombre de la sesión
echo 'Nombre: ' . session_name() . '<br>';

//variable para la fecha y hora de inicio de la sesión
$fecha_hora_inicio = date('d-m-Y H:i:s');

//Mostrar la fecha hora en la que se inicio la sesión
echo 'Fecha y hora : ' . $_SESSION['fecha_hora_inicio'] . '<br>';

//variable para las visitas a la página
$visitas = 0;

//Incremento el contador de visitas
$visitas++;

//Mostrar las visitas a esta página durante la sesión
echo 'Visitas: ' . $_SESSION['visitas'] . '<br>';

include 'index.php';