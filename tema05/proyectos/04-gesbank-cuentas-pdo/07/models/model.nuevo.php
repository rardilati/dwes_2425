<?php

/*
        Modelo: model.nuevo.php
        Descripción: genera los datos necesarios para añadir nueva cuenta
    */

# Símbolo monetario local
setlocale(LC_MONETARY, locales: "es_ES");



# Cargo los detalles del  formulario 
$num_cuenta = $_POST['num_cuenta'];
$id_cliente = $_POST['id_cliente'];
$fecha_alta = $_POST['fecha_alta'];
$fecha_ul_mov = $_POST['fecha_ul_mov'];
$num_mov = $_POST['num_mov'];
$saldo = $_POST['saldo'];



# Creamos objeto de la clase Class_cuenta
$cuenta = new Class_cuenta(
    null,
    $num_cuenta,
    $id_cliente,
    $fecha_alta,
    $fecha_ul_mov,
    $num_mov,
    $saldo,

);

# Creo un objeto de la clase tabla cuentas
$conexion = new Class_tabla_cuentas();


$conexion->create($cuenta);

$cliente = $conexion->getClientes();