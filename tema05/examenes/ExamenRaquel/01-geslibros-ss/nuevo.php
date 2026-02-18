<?php

/*
    controlador: nuevo.php
    descripción: muestra formulario añadir libro
*/

#Archivo Configuracion
include 'config/configDB.php';

#Clases
include 'class/class.conexion.php';
include 'class/class.libro.php';
include 'class/class.tabla_libros.php';

#Modelo
include 'models/model.nuevo.php';

#Vistas
include 'views/view.nuevo.php';