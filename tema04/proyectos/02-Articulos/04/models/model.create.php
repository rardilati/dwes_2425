<?php 
/*

    modelo: model.create.php 
    descripcion: añade el nuevo articulo a la tabla 

    Metodo POST:
    - id
    - descripcion
    - modelo
    - marca (indice)
    - unidades
    - precio
    - categorias[]
*/

#Cargo los detalles del formulario 
$id = $_POST['id'];
$descripcion = $_POST['descripcion'];
$modelo = $_POST['modelo'];
$marca = $_POST['marca'];
$unidades = $_POST['unidades'];
$precio = $_POST['precio'];
$categorias = $_POST['categorias'];


#Validaciones

#Crear objeto de la clase tabla_articulos
$obj_tabla_articulos = new Class_tabla_articulos();


#Cargo los articulos 
$obj_tabla_articulos->getDatos();

#Obtengo el array de marcas
$array_marcas = $obj_tabla_articulos->getMarcas();

#Obtengo el array de categorias
$array_categorias = $obj_tabla_articulos->getCategorias();


#Creo un objeto de la clase articulos a partir de los detalles del formulario
#OJO al orden de los parametros, deben coincidir con el orden de la clase articulo
$articulo = new Class_articulo(
    $id,
    $descripcion,
    $modelo,
    $marca,
    $categorias,
    $unidades,
    $precio
);

#Añadir el articulo a la tabla
$obj_tabla_articulos->create($articulo);


#Obtener la tabla de articulos
$array_articulos = $obj_tabla_articulos ->getTabla();









