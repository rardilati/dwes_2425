<?php

    /*
        Modelo: model.index.php
        Descripción: muestra los clientes

    */

   

    # Creo un objeto de la clase tabla clientes
    $tabla_clientes = new Class_tabla_clientes(
            'localhost',
            'root',
            '',
            'gesbank' );

    # Cargo tabla de clientes
    $clientes = $tabla_clientes->getClientes();

    
