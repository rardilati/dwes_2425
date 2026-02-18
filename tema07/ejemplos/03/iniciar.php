<?php 


/*
    Inicio de sesion
    
*/



//Inicio sesion
session_start();

echo 'sesion iniciada' . '<br>';


echo 'SID: ' . session_id() . '<br>';
echo 'NAME: ' . session_name();

include 'index.php';