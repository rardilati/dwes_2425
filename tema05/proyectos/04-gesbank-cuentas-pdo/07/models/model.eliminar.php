<?php

/*
        modelo: model.eliminar.php
        descripción: elimina cuenta de la tabla
        
        Método GET:

            - id: id de la cuenta
    */

# Cargamos el id de la cuenta que vamos a editar
$id = $_GET['id'];

# Conecto la base de datos gesbank
$conexion = new Class_tabla_cuentas();

# Eliminar cuenta
$cuentas = $conexion->eliminar($id);
