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


    /*
        método: create()
        descripcion: permite añadir un objeto de la clase corredores a la tabla
        
        parámetros:

            - $corredores - objeto de la clase corredores

    */
    public function create(Class_corredor $corredor)
    {
        try {

            // Crear la sentencia preparada
            $sql = "
        INSERT INTO 
           corredores( 
                    nombre,
                    apellidos,
                    ciudad,                      
                    email,
                    sexo,                 
                    id_categoria,
                    id_club,
                    edad
                   
                   )
        VALUES    (?, ?, ?, ?, ?, ?, ?, ?)                            
        ";

            // ejecuto la sentenecia preprada
            $stmt = $this->db->prepare($sql);

            // vinculación de parámetros
            $stmt->bind_param(
                'sssssssi',
                $nombre,
                $apellidos,
                $ciudad,
                $email,
                $sexo,
                $id_categoria,
                $id_club,
                $edad

            );

            // asignar valores
            $nombre = $corredor->nombre;
            $apellidos = $corredor->apellidos;
            $ciudad = $corredor->ciudad;
            $email = $corredor->email;
            $sexo = $corredor->sexo;
            $id_categoria = $corredor->id_categoria;
            $id_club = $corredor->id_club;
            $edad = $corredor->edad;


            // ejecutamos
            $stmt->execute();
        } catch (mysqli_sql_exception $e) {

            // error de  base dedatos
            include 'views/partials/errorDB.php';

            // libero sentencia preprada
            $stmt->close();

            // cierro conexión
            $this->db->close();

            // cancelo ejecución programa
            exit();
        }
    }

    /*
        método: read()
        descripcion: permite obtener el objeto de la clase corredores a partir del id del corredores 

        parámetros:

            - $id - id del corredor
    */
    public function read($id)
    {
        try {

            // Crear la sentencia sql
            $sql = "SELECT * FROM corredores WHERE id = ? LIMIT 1";

            // Creo la sentencia preprada objeto clase mysqli_stmt
            $stmt = $this->db->prepare($sql);

            // vinculación de parámetros
            $stmt->bind_param(
                'i',
                $id
            );

            // ejecutamos
            $stmt->execute();

            // Devolvemos objeto de la clase  mysqli_result
            $result = $stmt->get_result();

            // Devolvemos un objeto de la clase corredores
            return $result->fetch_object();
        } catch (mysqli_sql_exception $e) {

            // error de  base dedatos
            include 'views/partials/errorDB.php';

            // libero sentencia preprada
            $stmt->close();

            // libero result
            $result->close();

            // cierro conexión
            $this->db->close();

            // cancelo ejecución programa
            exit();
        }
    }

    /*
        método: update()
        descripcion: permite actualizar los detalles de un libro en la tabla

        parámetros:

            - $corredores - objeto de Class_corredores
            - $id - id del corredores
    */
    public function update(Class_corredor $corredor, $id)
    {
        try {

            // Crear la sentencia preparada
            $sql = "
            UPDATE corredores SET 
                    nombre = ?, 
                    apellidos = ?, 
                    ciudad = ?, 
                    email = ?, 
                    sexo = ?, 
                    id_categoria = ?, 
                    id_club = ?, 
                    edad = ?
            WHERE 
                    id = ?
            LIMIT 1                            
            ";

            // ejecuto la sentenecia preprada
            $stmt = $this->db->prepare($sql);

            // vinculación de parámetros
            $stmt->bind_param(
                'sssssiiii',
                $corredor->nombre,
                $corredor->apellidos,
                $corredor->ciudad,
                $corredor->email,
                $corredor->sexo,
                $corredor->id_categoria,
                $corredor->id_club,
                $corredor->edad,
                $id
            );

            // asignar valores
            $nombre = $corredor->nombre;
            $apellidos = $corredor->apellidos;
            $ciudad = $corredor->ciudad;
            $email = $corredor->email;
            $sexo = $corredor->sexo;
            $id_categoria = $corredor->id_categoria;
            $id_club = $corredor->id_club;
            $edad = $corredor->edad;
            $id = $corredor->id;

            // ejecutamos
            $stmt->execute();
        } catch (mysqli_sql_exception $e) {

            // error de  base dedatos
            include 'views/partials/errorDB.php';

            // libero result
            $stmt->close();

            // cierro conexión
            $this->db->close();

            // cancelo ejecución programa
            exit();
        }
    }


    /*
        método: delete()
        descripcion: permite eliminar un libro de la tabla

        parámetros:

            - $indice - índice de la tabla en la que se encuentra el libro
    */
    public function delete($id)
    {
        try {
            $sql = "DELETE FROM corredores WHERE id = ? LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            // error de  base dedatos
            include 'views/partials/errorDB.php';

            // libero stmt
            $stmt->close();

            // libero result
            $result->close();

            // cierro conexión
            $this->db->close();

            // cancelo ejecución programa
            exit();
        }
    }

    /*
       metodo: getCatrgorias()

        
    */
    public function getCategorias()
    {
        try {
            $sql = "SELECT id, nombreCorto FROM categorias ORDER BY nombreCorto ASC";
           
            $result = $this->db->query($sql);
            
            return $result->fetch_all(MYSQLI_ASSOC);

        } catch (mysqli_sql_exception $e) {

              // error de  base dedatos
              include 'views/partials/errorDB.php';

              // libero stmt
              $stmt->close();
  
              // libero result
              $result->close();
  
              // cierro conexión
              $this->db->close();
  
              // cancelo ejecución programa
              exit();
        }
    }



    /*
        metodo: getClubs()
    */
    public function getClubs()
    {
        try {
            $sql = "SELECT id, nombreCorto FROM clubs ORDER BY nombreCorto ASC";
            
            $result = $this->db->query($sql);

            return $result->fetch_all(MYSQLI_ASSOC);

        } catch (mysqli_sql_exception $e) {

             // error de  base dedatos
             include 'views/partials/errorDB.php';

             // libero stmt
             $stmt->close();
 
             // libero result
             $result->close();
 
             // cierro conexión
             $this->db->close();
 
             // cancelo ejecución programa
             exit();
        }
    }


    /*
        método: order()
        descripcion: devuelve un objeto de la clase mysqli_result con los 
        detalles de loscorredores  ordenados por un criterio.

        Parámetros:

            - criterio: posición de la columna en la tablacorredores
                        por la que quiero ordenar
    */

    public function order(int $criterio)
    {
        try {

            // sentencia sql
            $sql = "
        SELECT id, nombre, apellidos, ciudad, email, edad 
        FROM corredores
        ORDER BY $criterio;
        ";

            // ejecuto prepare
            $stmt = $this->db->prepare($sql);

            // vincular parámetros
            $stmt->bind_param(
                'i',
                $criterio
            );

            // ejecutamos
            $stmt->execute();

            // Devolvemos objeto de la clase  mysqli_result
            $result = $stmt->get_result();

            // Devolvemos mysqli_result
            return $result;
        } catch (mysqli_sql_exception $e) {

            // error de  base dedatos
            include 'views/partials/errorDB.php';

            // libero stmt
            $stmt->close();

            // libero result
            $result->close();

            // cierro conexión
            $this->db->close();

            // cancelo ejecución programa
            exit();
        }
    }

    public function filter($campo, $valor)
    {
        try {
            $sql = "SELECT * FROM corredores WHERE $campo LIKE ?";

            $stmt = $this->db->prepare($sql);

            $likeValue = "%" . $valor . "%";

            $stmt->bind_param('s', $likeValue);

            $stmt->execute();

            $result = $stmt->get_result();

            return $result->fetch_all(MYSQLI_ASSOC);

        } catch (mysqli_sql_exception $e) {

            include 'views/partials/errorDB.php';

            // libero stmt
            $stmt->close();

            // libero result
            $result->close();

            // cierro conexión
            $this->db->close();

            exit();
        }
    }
}
