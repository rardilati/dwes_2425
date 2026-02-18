<?php 
 
 /*
   Modelo : model.create.php 
   DEscripción:añade unn nuevo alumno a la tabla

   Metodo POST:
   -nombre
   -población
   -curso

  */

  #Extraemos los valores del formulario
  $id = $_POST['id'];
  $nombre = $_POST['nombre'];
  $poblacion= $_POST['poblacion'];
  $curso = $_POST['curso'];

  #Cargar tabla alumnos
  $alumnos = get_tabla_alumnos();

  #Creo un array asociativo con los detalles
  $alumno = [

    'id'=> $id,
    'nombre' => $nombre,
    'poblacion' => $poblacion,
    'curso' => $curso,

  ];

  #Añadir nuevo alumno a la tabla
$alumnos[] = $registro;