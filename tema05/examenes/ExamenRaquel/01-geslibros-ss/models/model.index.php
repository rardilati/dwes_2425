<?php

    /*
        Modelo: model.index.php
        Descripción: muestra los detalles de clientes

    */

    $conexion = new Class_tabla_libros();

    $stmt_libros = $conexion->get_libros();
    
