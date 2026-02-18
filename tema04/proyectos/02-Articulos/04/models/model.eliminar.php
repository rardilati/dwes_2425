<?php 

/*
    Modelo: model.eliminar.php 
    Descripcion: elimina un articulo de la tabla

    Método GET:
    - indice : de la tabla donde se encuentra el articulo que voy a eliminar 

*/

#Cargamos el indice del articulo
$indice =$_GET['indice'];

#Creo un objeto de la clase tabla de articulos
$obj_tabla_articulos = new Class_tabla_articulos();

#Cargo los datos de articulo
$obj_tabla_articulos->getDatos();


#Cargo el array de marcas- lista desplegable dinamica
$marcas = $obj_tabla_articulos->getMarcas();


#Obtener el objeto de articulo correspondiente a ese indice
$articulo = $obj_tabla_articulos->delete($indice);

#Obtener la tabla de articulos actualizadas para la vista
$array_articulos = $obj_tabla_articulos->getTabla();



