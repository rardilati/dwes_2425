<?php

    /*
        controlador: create.php
        descripción: añade nuevo cliente a la tabla

        Método POST:

            - detalles del alumno
    */

    # Clases
    include 'class/class.cliente.php';
    include 'class/class.conexion.php';
    include 'class/class.tabla_clientes.php';

  

    # Model
    include 'models/model.create.php';

    # Vista
    include 'views/view.index.php';