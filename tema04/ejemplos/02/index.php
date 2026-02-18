<?php 

/*

    Ejemplo
    Descripcion: crear objetos a partir de la clase Class_alumno

*/

#incluir archivo de la clase vehiculo
include 'Class/class.vehiculo.php';

#Creo un objeto de la clase vehiculo
$vehiculo = new Class_vehiculo('1234KBH', 50);

#Mostrar detalles del vehiculo
echo "Matricula: " . $vehiculo->getMatricula();
echo "<BR>";
echo "Velocidad: ". $vehiculo->getVelocidad(); 
