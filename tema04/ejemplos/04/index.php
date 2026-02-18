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
//$vehiculo->setMatricula('6712HRM');

//Solo si el atributo matricula ha sido declarado publico
$vehiculo->matricula ='6712HRM'; //Lo modificamos directamente no atraves de un metodo

#Establecer velocidad a 10km
//$vehiculo->setvelocidad(10);

//Solo si el atributo velocidad ha sido declarado publico
$vehiculo-> velocidad = 10;

#Mostrar detalles del vehiculo
echo "Matricula: " . $vehiculo->getMatricula();
echo "<BR>";
echo "Velocidad: ". $vehiculo->getVelocidad(); 