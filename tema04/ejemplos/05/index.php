<?php 
/*

        Ejemplo 5
        Descripcion: uso clase libro con encapsulamiento

*/

#Cargo  la clase libro
include 'class/class.libro.php';

#Creo un objeto 
$libro1 = new Class_libro();


#Asignar valores al libro
$libro1->setId(1);
$libro1->setTitulo('Cien años de soledad');
$libro1->setPrecio(10.54);
$libro1->setPaginas(25);
$libro1->setAutor('Gabriel Garcia Marquez');
$libro1->setTematicas(['Novela','Drama','Romance']);



#Mostrar detalles clase libro
echo 'Id:'. $libro1->getId();
echo '<BR>';

echo 'Titulo:'. $libro1->getTitulo();
echo '<BR>';

echo 'Precio:'. $libro1->getPrecio();
echo '<BR>';

echo 'Paginas:'. $libro1->getPaginas();
echo '<BR>';

echo 'Autor:'. $libro1->getAutor();
echo '<BR>';

echo 'Tematicas:'.implode(',', $libro1->getTematicas());
echo '<BR>';



#Crear objeto libro con parametros
$libro2 = new Class_libro(
        2,
        'La historia Interminable',
        23.45,
        34,
        'Mikel Ende',
        ['Novela', 'Ficcion','Juvenil']
);

#Mostrar detalles clase libro
echo 'Id:'. $libro2->getId();
echo '<BR>';

echo 'Titulo:'. $libro2->getTitulo();
echo '<BR>';

echo 'Precio:'. $libro2->getPrecio();
echo '<BR>';

echo 'Paginas:'. $libro2->getPaginas();
echo '<BR>';

echo 'Autor:'. $libro2->getAutor();
echo '<BR>';

echo 'Tematicas:'.implode(',', $libro2->getTematicas());
echo '<BR>';