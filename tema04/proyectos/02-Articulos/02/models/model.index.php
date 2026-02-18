<?php 

/*
    Modelo: model.index.php 
    Descripcion: genera array objetos de la clase articulos

*/

#Simbolo Monetario
setlocale(LC_MONETARY,"es_ES");


#Creo un objeto de la clase tabla articulos
$obj_tabla_articulos = new Class_tabla_articulos();


#Cargo tabla de marcas
$marcas = $obj_tabla_articulos ->getMarcas();

#Cargo tabla de categorias
$categorias = $obj_tabla_articulos ->getCategorias();

#Relleno el array de objetos
$obj_tabla_articulos -> getDatos();


#Obtener tabla de articulos
$array_articulos = $obj_tabla_articulos ->getTabla();



/*
var_dump($articulos); //objeto tabla articulos
exit(); 


*/