<?php

/*
    clase: class.tabla_cuentas.php
    descripcion: define la clase que va a contener el array de objetos de la clase cuentas.
*/

class Class_tabla_cuentas extends Class_conexion
{
    /*
        Método: getCuentas()
        Descripción: Devuelve un objeto PDOStatement con los detalles de las cuentas
    */
    public function getCuentas()
    {
        try {
            // Sentencia SQL
            $sql = "SELECT 
                        cuentas.id,
                        cuentas.num_cuenta,
                        cuentas.id_cliente,
                        CONCAT_WS(', ', clientes.apellidos, clientes.nombre) as Cliente,
                        cuentas.fecha_alta,
                        cuentas.fecha_ul_mov,
                        cuentas.num_movtos,
                        cuentas.saldo
                    FROM 
                        cuentas
                        LEFT JOIN clientes 
                            ON cuentas.id_cliente = clientes.id
                    ORDER BY cuentas.id";

            // Sentencia preparada
            $stmt = $this->pdo->prepare($sql);

            // Establezco el tipo de fetch
            $stmt->setFetchMode(PDO::FETCH_OBJ);

            // Ejecuto
            $stmt->execute();

            // Devuelvo el objeto PDOStatement
            return $stmt;
        } catch (PDOException $e) {

            // error de  base dedatos
            include 'views/partials/errorDB.php';

            // libero pdostatement
            $stmt = null;

            // cierro conexión
            $this->pdo = null;

            // cancelo ejecución programa
            exit();
        }
    }



    /*
        Método: create()
        Descripción: Permite añadir una cuenta a la tabla
        Parámetros: 
            - $cuenta - Objeto de la clase Cuenta
    */
    public function create(Class_cuenta $cuenta)
    {
        try {
            // Sentencia SQL
            $sql = "INSERT INTO cuentas (
                        num_cuenta,
                        id_cliente,
                        fecha_alta,
                        fecha_ul_mov,
                        num_movtos,
                        saldo
                    ) VALUES (
                        :num_cuenta,
                        :id_cliente,
                        :fecha_alta,
                        :fecha_ul_mov,
                        :num_movtos,
                        :saldo
                    )";

            // Objeto de la clase pdostatement
            $stmt = $this->pdo->prepare($sql);

            // Vinculación de parámetros
            $stmt->bindParam(':num_cuenta', $cuenta->num_cuenta, PDO::PARAM_STR, 20);
            $stmt->bindParam(':id_cliente', $cuenta->id_cliente, PDO::PARAM_INT);
            $stmt->bindParam(':fecha_alta', $cuenta->fecha_alta, PDO::PARAM_STR);
            $stmt->bindParam(':fecha_ul_mov', $cuenta->fecha_ul_mov, PDO::PARAM_STR);
            $stmt->bindParam(':num_movtos', $cuenta->num_movtos, PDO::PARAM_INT);
            $stmt->bindParam(':saldo', $cuenta->saldo, PDO::PARAM_STR);

            // Ejecuto
            $stmt->execute();
        } catch (PDOException $e) {

            // error de  base dedatos
            include 'views/partials/errorDB.php';

            // libero sentencia preprada
            $stmt->close();

            // cierro conexión
            $this->pdo->close();

            // cancelo ejecución programa
            exit();
        }
    }

    /*
        Método: read()
        Descripción: Devuelve una cuenta específica según su ID
        Parámetros: 
            - $id - ID de la cuenta
    */
    public function read($id)
    {
        try {
            // Sentencia SQL
            $sql = "SELECT 
                        id,
                        num_cuenta,
                        id_cliente,
                        fecha_alta,
                        fecha_ul_mov,
                        num_movtos,
                        saldo
                    FROM cuentas
                    WHERE id = :id
                    LIMIT 1";

            // Sentencia preparada
            $stmt = $this->pdo->prepare($sql);

            // vinculación de parámetros
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            // establecemos el tipo fetch
            $stmt->setFetchMode(PDO::FETCH_OBJ);

            // ejecutamos
            $stmt->execute();

            // Devolvemos objeto de la clase  Class_cliente
            return $stmt->fetch();
        } catch (PDOException $e) {

            // error de  base dedatos
            include 'views/partials/errorDB.php';

            // libero sentencia preprada
            $stmt->close();

            // cierro conexión
            $this->pdo->close();

            // cancelo ejecución programa
            exit();
        }
    }



    /*
        Método: update()
        Descripción: Actualiza los datos de una cuenta
        Parámetros: 
            - $cuenta - Objeto de la clase Cuenta
            - $id - ID de la cuenta
    */
    public function update(Class_cuenta $cuenta, $id)
    {
        try {
            // Sentencia SQL
            $sql = "UPDATE cuentas
                    SET 
                        num_cuenta = :num_cuenta,
                        id_cliente = :id_cliente,
                        fecha_alta = :fecha_alta,
                        fecha_ul_mov = :fecha_ul_mov,
                        num_movtos = :num_movtos,
                        saldo = :saldo,
                        update_at = CURRENT_TIMESTAMP
                    WHERE 
                        id = :id
                    LIMIT 1";

            // Sentencia preparada
            $stmt = $this->pdo->prepare($sql);

            // Vinculación de parámetros
            $stmt->bindParam(':num_cuenta', $cuenta->num_cuenta, PDO::PARAM_STR, 20);
            $stmt->bindParam(':id_cliente', $cuenta->id_cliente, PDO::PARAM_INT);
            $stmt->bindParam(':fecha_alta', $cuenta->fecha_alta, PDO::PARAM_STR);
            $stmt->bindParam(':fecha_ul_mov', $cuenta->fecha_ul_mov, PDO::PARAM_STR);
            $stmt->bindParam(':num_movtos', $cuenta->num_movtos, PDO::PARAM_INT);
            $stmt->bindParam(':saldo', $cuenta->saldo, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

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
        Método: mostrar()
        Descripción: Devuelve los datos de una cuenta específica sin permitir edición.
        Parámetros:
            - $id - ID de la cuenta a mostrar
    */
    public function mostrar($id)
    {
        try {
            $sql = "SELECT 
                        id, num_cuenta, id_cliente, fecha_alta, fecha_ul_mov, num_movtos, saldo
                    FROM 
                        cuentas
                    WHERE 
                        id = :id 
                    LIMIT 1
                    ";


            $stmt = $this->pdo->prepare($sql);

            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            $stmt->setFetchMode(PDO::FETCH_OBJ);

            $stmt->execute();

            return $stmt->fetch();
        } catch (PDOException $e) {
            include 'views/partials/errorDB.php';

            // libero stmt
            $stmt->close();

            exit();
        }
    }

    /*
        Método: eliminar()
        Descripción: Elimina una cuenta de la base de datos.
        Parámetros:
            - $id - ID de la cuenta a eliminar
    */
    public function eliminar($id)
    {
        try {
            $sql = "DELETE FROM 
                                cuentas 
                            WHERE 
                                id = :id 
                            LIMIT 1
                    ";



            // ejecuto prepare
            $stmt = $this->pdo->prepare($sql);

            // vincular parámetros
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            // ejecutamos
            $stmt->execute();

            return $stmt;
        } catch (PDOException $e) {

            // error de  base dedatos
            include 'views/partials/errorDB.php';

            // libero stmt
            $stmt->close();

            // cierro conexión
            $this->pdo->close();

            // cancelo ejecución programa
            exit();
        }
    }

    /*
        Método: ordenar()
        Descripción: Ordena las cuentas según una columna específica.
        Parámetros:
            - $criterio - Columna por la que se quiere ordenar
    */
    public function ordenar($criterio)
    {
        try {
            $sql = "SELECT 
                        cuentas.id, 
                        cuentas.num_cuenta,
                        cuentas.id_cliente, 
                        CONCAT_WS(', ', clientes.apellidos, clientes.nombre) as Cliente,
                        cuentas.fecha_alta, 
                        cuentas.fecha_ul_mov,
                        cuentas.num_movtos, 
                        cuentas.saldo
                    FROM 
                        cuentas
                    LEFT JOIN 
                        clientes ON cuentas.id_cliente = clientes.id
                    ORDER BY :criterio ";

            // ejecuto prepare
            $stmt = $this->pdo->prepare($sql);

            // vincular parámetros
            $stmt->bindParam(':criterio', $criterio, PDO::PARAM_INT);

            // tipo de fetch
            $stmt->setFetchMode(PDO::FETCH_OBJ);

            // ejecutamos
            $stmt->execute(); // Devolvemos objeto clase PDOStatement
            return $stmt;
        } catch (PDOException $e) {

            // error de  base dedatos
            include 'views/partials/errorDB.php';

            // libero stmt
            $stmt->close();

            // cierro conexión
            $this->pdo->close();

            // cancelo ejecución programa
            exit();
        }
    }


    /*
        Método: filtrar()
        Descripción: Filtra las cuentas según una expresión de búsqueda.
        Parámetros:
            - $expresion - Expresión de búsqueda
    */
    public function filtrar($expresion)
    {
        try {
            $sql = "SELECT 
                        cuentas.id, 
                        cuentas.num_cuenta, 
                        cuentas.id_cliente,
                        CONCAT_WS(', ', clientes.apellidos, clientes.nombre) as Cliente,
                        cuentas.fecha_alta, 
                        cuentas.fecha_alta, 
                        cuentas.fecha_ul_mov,
                        cuentas.num_movtos, 
                        cuentas.saldo
                    FROM 
                            cuentas
                    LEFT JOIN 
                            clientes 
                            ON 
                              cuentas.id_cliente = clientes.id
                    WHERE 
                            CONCAT_WS(' ', cuentas.id, cuentas.num_cuenta, cuentas.saldo,
                                    cuentas.fecha_alta, cuentas.fecha_ul_mov,
                                    cuentas.num_movtos, clientes.apellidos, clientes.nombre)
                          LIKE :expresion
                    ORDER BY cuentas.id";



            // ejecuto prepare
            $stmt = $this->pdo->prepare($sql);

            // arreglamos expresión para operador like
            $expresion = '%' . $expresion . '%';

            // vincular parámetros
            $stmt->bindParam(':expresion', $expresion, PDO::PARAM_STR, 255);

            // tipo fetch
            $stmt->setFetchMode(PDO::FETCH_OBJ);

            // ejecutamos
            $stmt->execute();

            return $stmt;
        } catch (PDOException $e) {

            // error de  base dedatos
            include 'views/partials/errorDB.php';

            // libero stmt
            $stmt = null;

            // cierro conexión
            $this->pdo = null;

            // cancelo ejecución programa
            exit();
        }
    }
}
