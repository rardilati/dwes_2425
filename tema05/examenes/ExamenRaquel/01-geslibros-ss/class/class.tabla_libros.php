<?php

/*
    clase: class.tabla_libros.php
    descripcion: define la clase que va a contener el array de objetos de la clase libro.
*/



class Class_tabla_libros extends Class_conexion
{


    /*
        método: getLibros()
        descripcion: devuelve un objeto pdostatement con los detalles de los libros
    */

    public function get_libros()
    {
        try {

            $sql=" SELECT
                        libros.id,
                        libros.titulo,
                        libros.precio,
                        libros.stock,
                        libros.fecha_edicion,
                        libros.isbn,
                        autores.nombre AS autor,
                        editoriales.nombre AS editorial,
                        libros.generos_id
                    FROM 
                            libros   
                    INNER JOIN 
                            autores ON libros.autor_id = autores.id
                    INNER JOIN 
                            editoriales ON libros.editorial_id = editoriales.id                  
                    ORDER BY 
                            id ASC 
                    ";

            $stmt = $this->pdo->prepare($sql);

            $stmt-> setfetchMode(PDO::FETCH_OBJ);
            
            $stmt->execute();


            return $stmt;

        } catch (PDOException $e) {

            include 'views/partials/errorDB.php';

            $stmt = null;

            
            exit();
        }
    }

    /*
        método: get_generos()
        descripcion: devuelve un array clave valor con la tabla géneros
    */

    public function get_generos()
    {
        try {
            $sql=" SELECT 
                           libros.generos_id,
                           generos.tema,
                    FROM
                            libros
                    INNER JOIN 
                            generos ON  libros.genoros_id = generos.id               


            ";

            
        } catch (PDOException $e) {

            include 'views/partials/errorDB.php';

            $stmt = null;

            
            exit();
        }

            
    }


    /*
        método: get_generos_asociados()
        descripcion: devuelve un array con los géneros asociados a un libro

        Parámetros:
        - $generos_id - lista indice de géneros asociados a un libro
    */

    public function get_generos_asociados($generos_id)
    {
        try {

           
        } catch (PDOException $e) {

            include 'views/partials/errorDB.php';

            $stmt = null;

            
            exit();
   
        }
    }

    /*
        método: get_autores()
        descripcion: devuelve un pdostatement par clave valor
    */

    public function get_autores()
    {
        try {

            

        } catch (PDOException $e) {

            include 'view/partials/errorDB.php';

            $stmt = null;

            
            exit();
            
        }
    }

    /*
        método: get_editoriales()
        descripcion: devuelve un pdostatement par clave valor
    */

    public function get_editoriales()
    {
        try {

            
            
        } catch (PDOException $e) {

            include 'views/partials/errorDB.php';

            $stmt = null;

            
            exit();
        }
    }

    /*
        método: create()
        descripcion: permite añadir un nuevo libro a la tabla
        
        parámetros:

            - $libro - objeto de la clase libro

    */
    public function create()
    {
        try {

            
            
        } catch (PDOException $e) {

            include 'views/partials/errorDB.php';

            $stmt = null;

            
            exit();
        }
    }

    

    /*
        método: order()
        descripcion: devuelve un objeto de la clase pdostatement con los 
        detalles de los libros  ordenados por un criterio.

        Parámetros:

            - criterio: posición de la columna en la tabla libros
                        por la que quiero ordenar
    */

    public function order()
    {
       try{




        } catch (PDOException $e) {

            include 'views/partials/errorDB.php';

            $stmt = null;

            
            exit();
        }
    }

}
