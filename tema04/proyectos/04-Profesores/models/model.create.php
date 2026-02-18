<?php
    /*
        autor: model.create.php
        descripción: añade el nuevo profesor a la tabla
        
       
    */

    # Cargo los detalles del  formulario
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $apellidos = $_POST['apellidos'];
    $nrp = $_POST['nrp'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $poblacion = $_POST['poblacion'];
    $especialidad = $_POST['especialidad'];
    $asignaturas = $_POST['asignaturas'];
    

    # Validación

   # Creo un objeto de la clase tabla de profesores
   $obj_tabla_profesores = new Class_tabla_profesores();
                            
   #  Cargo los datos del profesor
   $obj_tabla_profesores->getDatos();
   
   # Cargo el array de especialidades - lista desplegable dinámica
   $especialidades = $obj_tabla_profesores->getEspecialidades();

   # Cargo el array de asignaturas - lista checbox dinámica
   $asignaturas = $obj_tabla_profesores->getAsignaturas();

    # Crear un objeto de la clase profesor a partir de los detalles del formulario
    $profesor = new Class_profesor(
        $id,
        $nombre,
        $apellidos,
        $nrp,
        $fecha_nacimiento,
        $poblacion,
        $especialidad,
        $asignaturas
    );

    # Añadir el profesor a la tabla
    $obj_tabla_profesores->create($profesor);

    

    # Obtener el array 
    $array_profesores = $obj_tabla_profesores->tabla;