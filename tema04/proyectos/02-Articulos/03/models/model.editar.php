<?php 

/*
     modelo: model.editar.php 
     descripcion: carga los datos del articulo que deseo actualizar
  
     Metodo GET:
        - indice de la tabla donde se encuentra en articulo
 */


 #Cargamos el indice del articulo
 $indice =$_GET['indice'];

 #Creo un objeto de la clase tabla de articulos
 $obj_tabla_articulos = new Class_tabla_articulos();

 #Cargo los datos de articulo
$obj_tabla_articulos->getDatos();


 #Cargo el array de marcas- lista desplegable dinamica
 $marcas = $obj_tabla_articulos->getMarcas();

 #Cargo el array de categorias - check box dinamica
 $categorias = $obj_tabla_articulos->getCategorias();
 

 #Obtener el objeto de articulo correspondiente a ese indice
 $articulo = $obj_tabla_articulos->read($indice);


 /*
 var_dump($articulo);
 exit();
 */