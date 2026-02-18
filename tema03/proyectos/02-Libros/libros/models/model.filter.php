<?php
/*
    model.filter.php
    descripcion: permite filtrar la tabla a partir de una expresion
    Todas las filas que contengan dicha expresion se mostraran

    Metodo GET:
    - expresion: expresion de filtrado
    
*/
#Obtenemos patron
$expresion = $_GET['expresion'];


#Cargamos la tabla
$libros = get_tabla_libros();

#Filtramos la tabla a partir de la expresion

//Creo un array vacio donde irá cargando las filas que cumplen con la expresion de filtrado
$aux = [];

//Recorrer la tabla fila a fila para comprobar la expresion
foreach ($libros as $registro) {

    if (array_search($expresion, $registro, false)) {
        $aux[] = $registro;
    }
}

$libros = $aux;