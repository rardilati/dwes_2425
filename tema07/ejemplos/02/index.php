<?php 


/*
    Inicio de sesion
    Personalizar SID y NAME
*/
//Personalizar SID
session_id('1010000111RT');

//Personalizar NAME
session_name('Gesbank_01');


//Inicio sesion
session_start();

echo 'sesion iniciada' . '<br>';


echo 'SID: ' . session_id() . '<br>';
echo 'NAME: ' . session_name();