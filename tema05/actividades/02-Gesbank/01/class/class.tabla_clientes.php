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


    
    

   

}
