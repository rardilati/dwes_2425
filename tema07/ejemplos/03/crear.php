<?php 

/*
    Crear variables de sesion
*/

//inicio o continua session
session_start();

//Crea variables de session
$_SESSION['nombre'] = 'Juan';
$_SESSION['email'] = 'juan@gmail.com';
$_SESSION['perfil'] = 'Admin';

echo 'Variables de sesion creadas';

include 'index.php';