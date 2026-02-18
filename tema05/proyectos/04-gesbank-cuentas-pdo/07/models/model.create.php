<?php
    /*
        Modelo: model.create.php
        descripción: añade la nueva cuenta a la tabla
        
        Métod POST (cliente):
            - num_cuenta
            - cliente
            - fecha_alta
            - fecha_ul_mov
            - num_mov
            - saldo
            
    */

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
    
    # Añadimos cuenta a la tabla
    $conexion = new Class_tabla_cuentas();

    $conexion->create($cuenta);

  exit();