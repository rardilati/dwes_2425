<?php

/* 

Modelo: model.mostrar.php
Descripción: Carga los datos de la cuenta que deseo actualizar.

Método GET:
    - id: ID de la cuenta en la tabla. 

*/

// Cargar el ID de la cuenta 
$id = $_GET['id'];

# Creo un objeto de la clase tabla cuentas
$conexion = new Class_tabla_cuentas();

#obtener
$cuenta = $conexion->read($id);
