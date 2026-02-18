<?php 

/*
    Ejemplo sentencia preparada para añadir un alumno a la tabla alumnos de 
    la base de datos FP
*/

//1.Configuracion de la conexion
$server = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'fp';

// 2. Conexion a la base de datos

$db = new mysqli($server,$user,$pass,$dbname);

//Verificamos conexion
if($db->connect_errno){
    die("Error de Conexion ". $db->connect_error);
}

$sql = "
        INSERT INTO
            alumnos(
                    id,
                    nombre,
                    apellidos,
                    email,
                    telefono,
                    nacionalidad,
                    dni,
                    fechaNac,
                    id_curso
                   )
        VALUES     (null, ?,?,?,?,?,?,?,?)

";

$stmt = $db->prepare($sql);


//Verifico la sentencia 
if(!$stmt){
    die("Error al preparar sql ". $db->error);
}

//Vinculamos los parametros
$stmt->bind_param(
                    'sssisssi',
                    $nombre,
                    $apellidos,
                    $email,
                    $telefono,
                    $nacionalidad,
                    $dni,
                    $fechaNac,
                    $id_curso
);

//Asignamos valores
$nombre = "Juan";
$apellidos = "Sanchez";
$email="juansanchez@gmail.com";
$telefono= 664500397;
$nacionalidad = "España" ;
$dni= "58963401P";
$fechaNac= "2010/12/30";
$id_curso= 2;

$stmt->execute();


//4.Mensaje
echo "registro añadido correctamente";

//5.Cerrar la sentencia y la conexion
$stmt->close();
$db->close();