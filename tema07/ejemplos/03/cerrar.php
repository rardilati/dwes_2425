<?php 

// Inicio de sesión
session_start();

//destruye las variables de sesion
session_unset();

// Finalmente, destruir la sesión.
session_destroy();

echo 'SID: ' . session_id() . '<br>';
echo 'NAME: ' . session_name();

include 'index.php';
