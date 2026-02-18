<?php
/*
        controlador: mostrar.php
        descripción: muestra los detalles de un alumno sin edición

        parámetros:

            - Método GET:
                - id donde se ecuentra el alumno dentro de la tabla
    */
# Archivos de configuración
include 'config/configDB.php';

# Clases
include 'class/class.alumno.php';
include 'class/class.conexion.php';
include 'class/class.tabla_alumnos.php';

# Librerias

# Model
include 'models/model.mostrar.php';

# Vista
include 'views/view.mostrar.php';
