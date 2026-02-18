<?php 

/*

    Ejemplo
    Descripcion: crear objetos a partir de la clase Class_alumno

*/

#incluir archivo de la clase vehiculo
include 'Class/class.vehiculo.php';


#Creo un objeto de la clase vehiculo
$vehiculo = new Class_vehiculo();

#Establecer la matricula del vehiculo
$vehiculo->setMatricula('6712HRM');

#Establecer velocidad a 10km
$vehiculo->setvelocidad(10);

#Mostrar detalles del vehiculo
echo "Matricula: " . $vehiculo->getMatricula();
echo "<BR>";
echo "Velocidad: ". $vehiculo->getVelocidad(); 