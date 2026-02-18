<?php 

/*
    Mostrar cookies
*/  

//Comprobar si existe la cookie nombre
if(isset($_COOKIE['nombre'])){
    echo 'La cookie nombre tiene el valor: ' . $_COOKIE['nombre'] . '<br>';
}else{
    echo 'cookie nombre no existe <br>';
}

//Comprobar si existe la cookie edad
if(isset($_COOKIE['edad'])){
    echo 'La cookie edad tiene el valor: ' . $_COOKIE['edad'] . '<br>';
}else{
    echo 'cookie edad no existe <br>';
}

//Comprobar si existe la cookie ciudad
if(isset($_COOKIE['ciudad'])){
    echo 'La cookie ciudad tiene el valor: ' . $_COOKIE['ciudad'] . '<br>';
}else{
    echo 'cookie ciudad no existe <br>';
}

//mostrar array asociativo con todas las cookies
echo '<pre>';
print_r($_COOKIE);

include 'index.php';