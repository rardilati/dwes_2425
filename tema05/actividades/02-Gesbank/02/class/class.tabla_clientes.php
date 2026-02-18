<?php

/*
    clase: class.tabla_clientes.php
    descripcion: define la clase que va a contener el array de objetos de la clase clientes.
*/

class Class_tabla_clientes extends Class_conexion
{


    /*
        método: getClientes()
        descripcion: devuelve un objeto de la clase mysqli_result con los 
        detalles de los clientes
    */

    public function getClientes()
    {
        $sql = "
        SELECT 
            id,
            nombre,
            apellidos,
            telefono,
            ciudad,
            dni,
            email,
            create_at,
            update_at
        FROM 
            clientes
        ORDER BY
            apellidos ASC, nombre ASC
    ";

        // Ejecuto el comando SQL
        $result = $this->db->query($sql);

        // Devuelvo un objeto de la clase mysqli_result
        return $result;
    }


    /*
        método: create()
        descripcion: permite añadir un objeto de la clase cliente a la tabla
        
        parámetros:

            - $cliente - objeto de la clase cliente

    */
    public function create(Class_cliente $cliente)
    {
        $sql = "
    INSERT INTO 
        clientes(
            apellidos,
            nombre,
            telefono,
            ciudad,
            dni,
            email
        )
    VALUES (?, ?, ?, ?, ?, ?)
    ";

        // Preparar la sentencia
        $stmt = $this->db->prepare($sql);

        // Verificar si se preparó correctamente
        if (!$stmt) {
            die("Error al preparar la sentencia SQL: " . $this->db->error);
        }

        // Vincular parámetros
        $stmt->bind_param(
            'ssssss',
            $apellidos,
            $nombre,
            $telefono,
            $ciudad,
            $dni,
            $email
        );

        // Asignar valores
        $apellidos = $cliente->apellidos;
        $nombre = $cliente->nombre;
        $telefono = $cliente->telefono;
        $ciudad = $cliente->ciudad;
        $dni = $cliente->dni;
        $email = $cliente->email;

        // Ejecutar la sentencia
        $stmt->execute();
    }

    /*
        método: read()
        descripcion: permite obtener el objeto de la clase cliente a partir de un índice 
        de la tabla

        parámetros:

            - $indice - índice de la tabla
    */


    /*
        método: update()
        descripcion: permite actualizar los detalles de un cliente en la tabla

        parámetros:

            - $cliente - objeto de la clase cliente, con los detalles actualizados 
            - $indice - índice de la tabla
    */



    /*
        método: delete()
        descripcion: permite eliminar un cliente de la tabla

        parámetros:

            - $indice - índice de la tabla en la que se encuentra el cliente
    */
}
