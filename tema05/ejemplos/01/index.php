<?php 

/*
    Conexión a base de datos:
    - servidor: localhost
    - usuario: root
    - password: 
    - base de datos: fp

*/

#Variable de conexión
$ip = '127:0.0.1.3306';
$server = 'localhost';
$user = 'root';
$pass = '';
$bd = 'fp';


#Establecemos la conexion
$conexion = new mysqli($server,$user,$pass,$bd);


#Verificamos conexion
if($conexion->connect_errno){
    echo 'ERROR DE CONEXION Nº: '. $conexion->connect_errno;
    echo '<br>';
    echo 'DESCRIPCION ERROR : ' . $conexion->connect_error;
    exit();
}

echo "conexion establecida con éxito";

#ejecuto sql
$sql = 'select * from alumnos order by id';
$result = $conexion->query($sql);

#Manejo de resultado
// $result objeto de clase mysqli_result

#Muestro todos los alumnos
while ($alumno = $result->fetch_assoc()){
    echo 'id: '.$alumno['id'];
    echo '<br>';
    echo 'nombre: '.$alumno['nombre'];
    echo '<br>';
    echo 'poblacion: '.$alumno['poblacion'];
    echo '<br>';
}

#Libero memoria y cierro conexion
$result->free();
$conexion->close();


