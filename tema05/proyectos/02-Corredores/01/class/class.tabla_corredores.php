<?php

/*
    clase: class.tabla_corredores.php
    descripcion: define la clase que va a contener el array de objetos de la clase corredores
*/

class Class_tabla_corredores extends Class_conexion
{


    /*
        método: getCorredores()
        descripcion: devuelve un objeto de la clase mysqli_result con los
        detalles de los corredores
    */

    public function getCorredores()
    {
        try {
            $sql = "SELECT
                corredores.id,
                concat_ws(', ', corredores.apellidos, corredores.nombre) AS corredor,
                corredores.ciudad,
                corredores.email,
                categorias.nombreCorto as categoria,
                clubs.nombre as club,
                corredores.edad
            FROM
                corredores
                    INNER JOIN
                        categorias
                             ON corredores.id_club = categorias.id
                    INNER JOIN
                        clubs
                            ON corredores.id_club = clubs.id
            ORDER BY corredores.id
        ";

            // ejecuto comando sql
            $result = $this->db->query($sql);

            // obtengo un objeto de la clase mysqli_result
            // devuelvo dicho objeto
            return $result;
        } catch (mysqli_sql_exception $e) {
            include "views/partials/errorBD.php";

            #liberar resultados
            $result->free();
            #cierro conexion
            $this->db->close();
            #cierro ejecucion del programa
            exit();
        }
    }
}