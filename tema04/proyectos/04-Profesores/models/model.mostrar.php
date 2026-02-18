<?php

/*
    Modelo: model.show.php
    Descripción: Muestra formulario con los detalles 
    no editables de un profesor

    
*/

# Cargo id del profesor que voy a editar
$id = $_GET['indice'];

# Creo un objeto de la clase tabla de profesores
$obj_tabla_profesores = new Class_tabla_profesores();
                            

# Cargar la tabla de profesores
$obj_tabla_profesores->tabla;

# Buscar id en la tabla profesores y devuelve índice.
$indice_mostrar = $profesores->id;

# Cargo el array de especialidades - lista desplegable dinámica
$especialidades = $obj_tabla_profesores->getEspecialidades();

# Cargo el array de etiquetas - lista checbox dinámica
$asignaturas = $obj_tabla_profesores->getAsignaturas();

