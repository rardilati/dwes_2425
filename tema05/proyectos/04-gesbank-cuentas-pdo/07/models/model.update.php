<?php

/*
    Modelo: model.update.php
    Descripción: actualiza los datos de la cuenta

     Métod POST:
        
        - Los detalles de la cuenta
    
    Método GET:

        - id de la cuenta
*/

# Símbolo monetario local
setlocale(LC_MONETARY, "es_ES");

# Cargo el id de la cuenta
$id = $_GET['id'];


 # Cargo los detalles del  formulario
  
 $num_cuenta = $_POST['num_cuenta'];
 $id_cliente = $_POST['id_cliente'];
 $fecha_alta = $_POST['fecha_alta'];
 $fecha_ul_mov = $_POST['fecha_ul_mov'];
 $num_mov = $_POST['num_mov'];
 $saldo = $_POST['saldo'];

# Validación

 # Creamos objeto de la clase Class_cuenta
  $cuenta = new Class_cuenta (
        null,
        $num_cuenta,
        $id_cliente,
        $fecha_alta,
        $fecha_ul_mov,
        $num_mov,
        $saldo,

    );

# Conecto con la base de datos gesbank
$conexion = new Class_tabla_cuentas();

# Llamo al método update de Class_tabla_cuentas
$conexion->update($cuenta, $id);









