<?php 

// Inicio de sesión
session_start();

// Obtiene los datos de la sesión
$sid = session_id();
$session_name = session_name();
$total_visits = $_SESSION['visitas'];
$fecha_hora_inicio = $_SESSION['fecha_hora_inicio'];
$fecha_hora_fin = date('d-m-Y H:i:s');
$duracion_sesion = strtotime($fecha_hora_fin) - strtotime($fecha_hora_inicio);

// Incrementa el contador de visitas
$total_visits++;

// Muestra los datos de la sesión
echo 'SID: ' . $sid . '<br>';
echo 'Nombre: ' . $session_name . '<br>';
echo 'Fecha y hora de inicio: ' . $fecha_hora_inicio . '<br>';
echo 'Fecha y hora de fin: ' . $fecha_hora_fin . '<br>';
echo 'Duración de la sesión: ' . $duracion_sesion . ' segundos<br>';
echo 'Visitas: ' . $total_visits . '<br>';

//destruye las variables de sesion
session_unset();

//destruye la sesion
session_destroy();

//redirige a la página de inicio
header('Location: home.php');