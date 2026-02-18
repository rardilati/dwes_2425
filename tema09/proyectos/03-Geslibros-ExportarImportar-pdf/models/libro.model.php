<?php

/*
    libroModel.php

    Modelo del controlador libro

    Métodos:

        - get()
*/

class libroModel extends Model
{

    /*
        método: get()

        Extre los detalles de la tabla libros
    */
    public function get()
    {

        try {

            // sentencia sql
            $sql = "SELECT
                        libros.id,
                        libros.titulo,
                        autores.nombre AS autor,
                        editoriales.nombre AS editorial,
                        GROUP_CONCAT(generos.tema ORDER BY generos.tema ASC SEPARATOR ', ') AS generos_nombre,
                        libros.stock,
                        libros.precio,
                        libros.fecha_edicion,
                        libros.isbn                    
                        
                    FROM 
                            libros   
                    INNER JOIN 
                            autores ON libros.autor_id = autores.id
                    INNER JOIN 
                            editoriales ON libros.editorial_id = editoriales.id   
                    INNER JOIN 
                            generos ON FIND_IN_SET(generos.id, libros.generos_id) > 0
                    GROUP BY
                            libros.id                       
                    ORDER BY 
                            id ASC 
                    ";

            // conectamos con la base de datos
            $conexion = $this->db->connect();

            // ejecuto prepare
            $stmt = $conexion->prepare($sql);

            // establezco tipo fetch
            $stmt->setFetchMode(PDO::FETCH_OBJ);

            // ejecutamos
            $stmt->execute();

            // devuelvo objeto stmtatement
            return $stmt;
        } catch (PDOException $e) {

            // error base de datos
            require 'template/partials/errorDB.partial.php';
            $stmt = null;
            $conexion = null;
            $this->db = null;
        }
    }

    /*
         método: get_generos()

         
    */

    public function get_generos()
    {

        try {

            //Sentencia SQL
            $sql = " SELECT 
                            id,
                            tema
                        FROM
                            generos 
                        ORDER BY tema ASC;                 
                    ";

            // conectamos con la base de datos
            $conexion = $this->db->connect();

            // ejecuto prepare
            $stmt = $conexion->prepare($sql);

            // establezco tipo fetch
            $stmt->setFetchMode(PDO::FETCH_KEY_PAIR);

            // ejecutamos
            $stmt->execute();

            // devuelvo objeto stmtatement
            return $stmt->fetchAll();
        } catch (PDOException $e) {

            // error base de datos
            require 'template/partials/errorDB.partial.php';
            $stmt = null;
            $conexion = null;
            $this->db = null;
        }
    }




    /*
         método: get_generos_asociados()

         Parámetros:
               - $generos_id - lista indice de géneros asociados a un libro
    */


    public function get_generos_asociados($generos_id)
    {
        try {
            // Convierte lista de géneros en un array
            $generos_id = explode(', ', $generos_id);

            // Obtiene la lista de géneros
            $generos = $this->get_generos();

            // Array nominativo de géneros
            $generos_nominativo = [];

            // Recorre array de la lista de géneros de un libro
            foreach ($generos_id as $genero_id) {
                $generos_nominativo[] = $generos[$genero_id];
            }

            // Devuelve array de géneros
            return $generos_nominativo;
        } catch (PDOException $e) {
            // Error de base de datos
            include 'views/partials/errorDB.php';

            // Libero pdo statement
            $stmt = null;

            // Cierro conexión
            $this->db = null;

            // Cancelo ejecución programa
            exit();
        }
    }

    /*
       método: get_autores()

       Extre los detalles de los autores para generar lista desplegable 
       dinámica

   */
  public function get_autores()
  {
      try {
          //Sentencia SQL
          $sql = "SELECT 
                          id, 
                          nombre 
                  FROM 
                          autores 
                  ORDER BY 
                          nombre ASC
                  ";

            // conectamos con la base de datos
            $conexion = $this->db->connect();

            // ejecuto prepare
            $stmt = $conexion->prepare($sql);

            // establezco tipo fetch
            $stmt->setFetchMode(PDO::FETCH_KEY_PAIR);

            // ejecutamos
            $stmt->execute();

            // devuelvo objeto stmtatement
            return $stmt->fetchAll();
        } catch (PDOException $e) {

            // error base de datos
            require 'template/partials/errorDB.partial.php';
            $stmt = null;
            $conexion = null;
            $this->db = null;
        }
    }

     /*
       método: get_editoriales()

       Extre los detalles de las editoriales para generar lista desplegable 
       dinámica
       
   */

   public function get_editoriales()
    {
        try {
            $sql = "SELECT 
                        id, 
                        nombre 
                    FROM 
                        editoriales 
                    ORDER BY 
                        nombre 
                    ASC
                    ";


             // conectamos con la base de datos
             $conexion = $this->db->connect();

             // ejecuto prepare
             $stmt = $conexion->prepare($sql);
 
             // establezco tipo fetch
             $stmt->setFetchMode(PDO::FETCH_KEY_PAIR);
 
             // ejecutamos
             $stmt->execute();
 
             // devuelvo objeto stmtatement
             return $stmt->fetchAll();
         } catch (PDOException $e) {
 
             // error base de datos
             require 'template/partials/errorDB.partial.php';
             $stmt = null;
             $conexion = null;
             $this->db = null;
         }
     }





    /*
        método: create

        descripción: añade nuevo libro
        parámetros: objeto de classLibro
    */

    public function create(classLibro $libro)
    {

        try {
            $sql = "INSERT INTO 
                            libros (
                                        titulo, 
                                        precio, 
                                        stock, 
                                        fecha_edicion, 
                                        isbn, 
                                        autor_id, 
                                        editorial_id, 
                                        generos_id

                                    )
                VALUES 
                            (
                                :titulo, 
                                :precio, 
                                :stock, 
                                :fecha_edicion, 
                                :isbn, 
                                :autor_id, 
                                :editorial_id, 
                                :generos_id
                                
                            )
                ";

            # Conectar con la base de datos
            $conexion = $this->db->connect();


            $stmt = $conexion->prepare($sql);

            // Vincular parámetros con validación
            $stmt->bindParam(':titulo', $libro->titulo, PDO::PARAM_STR, 50);
            $stmt->bindParam(':precio', $libro->precio, PDO::PARAM_STR);
            $stmt->bindParam(':stock', $libro->stock, PDO::PARAM_INT);
            $stmt->bindParam(':fecha_edicion', $libro->fecha_edicion, PDO::PARAM_STR);
            $stmt->bindParam(':isbn', $libro->isbn, PDO::PARAM_STR);
            $stmt->bindParam(':autor_id', $libro->autor_id, PDO::PARAM_STR, 60);
            $stmt->bindParam(':editorial_id', $libro->editorial_id, PDO::PARAM_STR, 50);
            $stmt->bindParam(':generos_id', $libro->generos_id, PDO::PARAM_STR);



            // añado libro
            $stmt->execute();

        } catch (PDOException $e) {
            // error base de datos
            require_once 'template/partials/errorDB.partial.php';
            $stmt = null;
            $conexion = null;
            $this->db = null;
        }
    }

    /*
        método: read

        descripción: obtiene los detalles de un libro
        parámetros: id del libro
        devuelve: objeto con los detalles del libro
        
    */

    public function read(int $id)
    {

        try {
            $sql = "SELECT 
                            libros.id,
                            libros.titulo,
                            autores.nombre AS autor,
                            editoriales.nombre AS editorial,
                            libros.precio,
                            libros.stock,
                            libros.fecha_edicion,
                            libros.isbn,
                            libros.autor_id,
                            libros.editorial_id,
                            libros.generos_id 
                    FROM 
                            libros 
                    INNER JOIN 
                            autores ON libros.autor_id = autores.id
                    INNER JOIN 
                            editoriales ON libros.editorial_id = editoriales.id          
                    WHERE 
                            libros.id = :id
                    LIMIT 1
                    ";

            # Conectar con la base de datos
            $conexion = $this->db->connect();


            $stmt = $conexion->prepare($sql);

            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->setFetchMode(PDO::FETCH_OBJ);
            $stmt->execute();

            return $stmt->fetch();
        } catch (PDOException $e) {
            // // error base de datos
            require_once 'template/partials/errorDB.partial.php';
            $stmt = null;
            $conexion = null;
            $this->db = null;
            exit();
        }
    }

    /*
        método: update

        descripción: actualiza los detalles de un libro

        @param:
            - objeto de classLibro
            - id del libro
    */

    public function update(classLibro $libro, $id)
    {

        try {

            $sql = "UPDATE 
                            libros 
                    SET 
                            titulo = :titulo, 
                            precio = :precio, 
                            stock = :stock, 
                            fecha_edicion = :fecha_edicion, 
                            isbn = :isbn, 
                            autor_id = :autor_id, 
                            editorial_id = :editorial_id, 
                            generos_id = :generos_id 
                    WHERE 
                            id = :id";

            $conexion = $this->db->connect();

            $stmt = $conexion->prepare($sql);

            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            // Vincular parámetros con validación
            $stmt->bindParam(':titulo', $libro->titulo, PDO::PARAM_STR, 50);
            $stmt->bindParam(':precio', $libro->precio, PDO::PARAM_STR);
            $stmt->bindParam(':stock', $libro->stock, PDO::PARAM_INT);
            $stmt->bindParam(':fecha_edicion', $libro->fecha_edicion, PDO::PARAM_STR);
            $stmt->bindParam(':isbn', $libro->isbn, PDO::PARAM_STR);
            $stmt->bindParam(':autor_id', $libro->autor_id, PDO::PARAM_STR, 60);
            $stmt->bindParam(':editorial_id', $libro->editorial_id, PDO::PARAM_STR, 50);
            $stmt->bindParam(':generos_id', $libro->generos_id, PDO::PARAM_STR);

            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            $stmt->execute();
        } catch (PDOException $e) {
            // error base de datos
            require_once 'template/partials/errorDB.partial.php';
            $stmt = null;
            $conexion = null;
            $this->db = null;
            exit();
        }
    }

    /*
        método: delete

        descripción: elimina un libro

        @param: id del libro
    */

    public function delete(int $id)
    {

        try {

            $sql = "DELETE FROM 
                            libros 
                WHERE 
                        id = :id
                LIMIT 1 
                ";

            $conexion = $this->db->connect();

            $stmt = $conexion->prepare($sql);

            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            $stmt->execute();
        } catch (PDOException $e) {
            // error base de datos
            require_once 'template/partials/errorDB.partial.php';
            $stmt = null;
            $conexion = null;
            $this->db = null;
            exit();
        }
    }

    /*
        método: validateIdLibro

        descripción: valida el id de un libro. Que exista en la base de datos

        @param: 
            - id del libro

    */

    public function validateIdLibro(int $id) {

        try {

            $sql = "
                SELECT 
                    id
                FROM 
                    libros
                WHERE
                    id = :id
            ";

            $conexion = $this->db->connect();
            $stmt = $conexion->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() == 1) {
                return TRUE;
            } 

            return FALSE;
            

        } catch (PDOException $e) {

            // error base de datos
            require_once 'template/partials/errorDB.partial.php';
            $stmt = null;
            $conexion = null;
            $this->db = null;
            exit();
        }
    }

    /*
        método: filter

        descripción: filtra los libros por una expresión

        @param: expresión a buscar
    */
    public function filter($expresion)
    {
        try {
            $sql = "SELECT 
                        libros.id,
                        libros.titulo,
                        autores.nombre AS autor,
                        editoriales.nombre AS editorial,
                        GROUP_CONCAT(generos.tema ORDER BY generos.tema ASC SEPARATOR ', ') AS generos_nombre,
                        libros.stock,
                        libros.precio,
                        libros.fecha_edicion,
                        libros.isbn                    
                        
                    FROM 
                            libros   
                    INNER JOIN 
                            autores ON libros.autor_id = autores.id
                    INNER JOIN 
                            editoriales ON libros.editorial_id = editoriales.id   
                    INNER JOIN 
                            generos ON FIND_IN_SET(generos.id, libros.generos_id) > 0
                                              
                           
                    GROUP BY
                            libros.id

                    HAVING  CONCAT_WS(  ',', 
                                        libros.titulo, 
                                        autores.nombre, 
                                        editoriales.nombre,
                                        generos_nombre,  
                                        libros.stock, 
                                        libros.precio,
                                        libros.isbn,
                                        libros.fecha_edicion
                                    ) 
                    LIKE 
                            :expresion
                    ORDER BY 
                            libros.id            
                    
                ";

            # Conectar con la base de datos
            $conexion = $this->db->connect();

            $stmt = $conexion->prepare($sql);

            $stmt->bindValue(':expresion', '%' . $expresion . '%', PDO::PARAM_STR);

            $stmt->setFetchMode(PDO::FETCH_OBJ);

            $stmt->execute();
            
            return $stmt;
        } catch (PDOException $e) {

            // error base de datos
            require_once 'template/partials/errorDB.partial.php';
            $stmt = null;
            $conexion = null;
            $this->db = null;
            exit();
        }
    }

    /*
        método: order

        descripción: ordena los libros por un campo

        @param: campo por el que ordenar
    */
    public function order(int $criterio)
    {

        try {

            # comando sql
            $sql = "SELECT 
                        libros.id,
                        libros.titulo,
                        autores.nombre AS autor,
                        editoriales.nombre AS editorial,
                        GROUP_CONCAT(generos.tema ORDER BY generos.tema ASC SEPARATOR ',') AS generos_nombre,
                        libros.stock,
                        libros.precio,
                        libros.fecha_edicion,
                        libros.isbn                    
                        
                    FROM 
                            libros   
                    INNER JOIN 
                            autores ON libros.autor_id = autores.id
                    INNER JOIN 
                            editoriales ON libros.editorial_id = editoriales.id   
                    INNER JOIN 
                            generos ON FIND_IN_SET(generos.id, libros.generos_id) > 0
                    GROUP BY
                            libros.id          
                    ORDER BY :criterio ASC
                    ";


            # conectamos con la base de datos

            // $this->db es un objeto de la clase database
            // ejecuto el método connect de esa clase

            $conexion = $this->db->connect();

            # ejecutamos mediante prepare
            $stmt = $conexion->prepare($sql);

            $stmt->bindParam(':criterio', $criterio, PDO::PARAM_INT);

            # establecemos  tipo fetch
            $stmt->setFetchMode(PDO::FETCH_OBJ);

            #  ejecutamos 
            $stmt->execute();

            # devuelvo objeto stmtatement
            return $stmt;
        } catch (PDOException $e) {

            // error base de datos
            require_once 'template/partials/errorDB.partial.php';
            $stmt = null;
            $conexion = null;
            $this->db = null;
            exit();
        }
    }


    /*
        metodo: validateForeignKeyAutor

        descripcion: valida el autor de un libro. Que no exista en la tabla autores

        @param: 
            - id del autor
    */


    public function validateForeignKeyAutor($id)
    {
        try {
            $sql = "SELECT 
                        id 
                    FROM 
                        autores 
                    WHERE 
                        id = :id
                    LIMIT 1
                    ";

            $conexion = $this->db->connect();

            $stmt = $conexion->prepare($sql);

            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            $stmt->execute();

            return $stmt->fetch();
        } catch (PDOException $e) {
            // error base de datos
            require_once 'template/partials/errorDB.partial.php';
            $stmt = null;
            $conexion = null;
            $this->db = null;
            exit();
        }
    }

    /*
        metodo: validateForeignKeyEditorial

        descripcion: valida la editorial de un libro. Que no exista en la tabla editoriales

        @param: 
            - id de la editorial
    */

    public function validateForeignKeyEditorial($id)
    {
        try {
            $sql = "SELECT 
                        id 
                    FROM 
                        editoriales 
                    WHERE 
                        id = :id
                    LIMIT 1
                    ";

            $conexion = $this->db->connect();

            $stmt = $conexion->prepare($sql);

            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            $stmt->execute();

            return $stmt->fetch();
        } catch (PDOException $e) {
            // error base de datos
            require_once 'template/partials/errorDB.partial.php';
            $stmt = null;
            $conexion = null;
            $this->db = null;
            exit();
        }
    }

    /*
        metodo: validateForeignKeyGenero

        descripcion: valida el género de un libro. Que no exista en la tabla generos

        @param: 
            - id del género
    */

    public function validateForeignKeyGenero($id)
    {
        try {
            $sql = "SELECT 
                        id 
                    FROM 
                        generos 
                    WHERE 
                        id = :id
                    LIMIT 1
                    ";

            $conexion = $this->db->connect();

            $stmt = $conexion->prepare($sql);

            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            $stmt->execute();

            return $stmt->fetch();
        } catch (PDOException $e) {
            // error base de datos
            require_once 'template/partials/errorDB.partial.php';
            $stmt = null;
            $conexion = null;
            $this->db = null;
            exit();
        }
    }

    /*
        metodo: validateISBN
    */

    public function validateISBN($isbn)
    {
        try {
            $sql = "SELECT 
                        id 
                    FROM 
                        libros 
                    WHERE 
                        isbn = :isbn
                    LIMIT 1
                    ";

            $conexion = $this->db->connect();

            $stmt = $conexion->prepare($sql);

            $stmt->bindParam(':isbn', $isbn, PDO::PARAM_STR);

            $stmt->execute();

            return $stmt->fetch();
        } catch (PDOException $e) {
            // error base de datos
            require_once 'template/partials/errorDB.partial.php';
            $stmt = null;
            $conexion = null;
            $this->db = null;
            exit();
        }
    }
    
      /*
        método: get_csv()

        Extre los detalles de la tabla libros
    */

    public function get_csv(){
        
        try {

            // sentencia sql
            $sql = "SELECT
                        libros.id,
                        libros.titulo,
                        autores.nombre AS autor,
                        editoriales.nombre AS editorial,
                        GROUP_CONCAT(generos.tema ORDER BY generos.tema ASC SEPARATOR ', ') AS generos_nombre,
                        libros.stock,
                        libros.precio,
                        libros.fecha_edicion,
                        libros.isbn                    
                        
                    FROM 
                            libros   
                    INNER JOIN 
                            autores ON libros.autor_id = autores.id
                    INNER JOIN 
                            editoriales ON libros.editorial_id = editoriales.id   
                    INNER JOIN 
                            generos ON FIND_IN_SET(generos.id, libros.generos_id) > 0
                    GROUP BY
                            libros.id                       
                    ORDER BY 
                            id ASC 
                    ";

            // conectamos con la base de datos
            $conexion = $this->db->connect();

           // ejecuto prepare
           $stmt = $conexion->prepare($sql);

           // establezco tipo fetch
           $stmt->setFetchMode(PDO::FETCH_NUM);

           // ejecutamos
           $stmt->execute();

           // devuelvo objeto stmtatement
           return $stmt;

        } catch (PDOException $e) {

            // error base de datos
            require 'template/partials/errorDB.partial.php';
            $stmt = null;
            $conexion = null;
            $this->db = null;
        }
    }

    /*
        método: import

        descripción: importa un fichero csv con los datos de los libros

        @param: 

            - $libros array con los datos del fichero csv

    */

    public function import($libros){
        
        try {

            $sql = "INSERT INTO 
                            libros (
                                        titulo, 
                                        autor_id, 
                                        editorial_id, 
                                        generos_id,
                                        stock,
                                        precio, 
                                        fecha_edicion, 
                                        isbn                                         

                                    )
                VALUES 
                            (
                                :titulo, 
                                :autor_id, 
                                :editorial_id, 
                                :generos_id,
                                :stock,
                                :precio, 
                                :fecha_edicion, 
                                :isbn
                                
                            )
                ";

            # Conectar con la base de datos
            $conexion = $this->db->connect();

            $stmt = $conexion->prepare($sql);

            foreach ($libros as $libro) {

                $stmt->bindParam(':titulo', $libro[0], PDO::PARAM_STR, 50);
                $stmt->bindParam(':autor_id', $libro[1], PDO::PARAM_INT);
                $stmt->bindParam(':editorial_id', $libro[2], PDO::PARAM_INT);
                $stmt->bindParam(':generos_id', $libro[3], PDO::PARAM_STR);
                $stmt->bindParam(':stock', $libro[4], PDO::PARAM_INT);
                $stmt->bindParam(':precio', $libro[5], PDO::PARAM_STR);
                $stmt->bindParam(':fecha_edicion', $libro[6], PDO::PARAM_STR);
                $stmt->bindParam(':isbn', $libro[7], PDO::PARAM_STR);
                

                $stmt->execute();
            }

        } catch (PDOException $e) {
            // error base de datos
            require_once 'template/partials/errorDB.partial.php';
            $stmt = null;
            $conexion = null;
            $this->db = null;
        }
    }



}
