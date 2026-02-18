<?php 

/*
    Modelo: model.nuevo.php 
    Descripcion: genera los datos necesarios para añadir nuevo articulo

*/

#Simbolo Monetario
setlocale(LC_MONETARY,"es_ES");


#Creo un objeto de la clase tabla articulos
$obj_tabla_articulos = new Class_tabla_articulos();


#Cargo tabla de marcas
$marcas = $obj_tabla_articulos ->getMarcas();

#Cargo tabla de categorias
$categorias = $obj_tabla_articulos ->getCategorias();



