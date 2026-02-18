<?php
/*
    model.order.php
    descripcion: permite ordenar la tabla por cualquiera 
    de las columnas siempre en orden ascendente

    Metodo GET:
    - criterio: id, titulo, auto, editorial, genero, precio
    
*/
#Obtenemos criterio de ordenacion
$criterio = $_GET['criterio'];


#Cargamos la tabla
$libros = get_tabla_libros();

#Ordenar tabla 

//Cargo en un array todos los valores de la columna de ordenacion
$aux = array_column($libros,$criterio);

//Funcion array_multissort
array_multisort($aux, SORT_ASC,$libros);