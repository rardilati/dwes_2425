<!Doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Datos Personales</title>
    
</head>

<body>

<?php


    // Mostrar la información en una tabla HTML
    echo "<table border='1'>";
    echo "<tr><th>Campo</th><th>Valor</th></tr>"; //th -> Define una celda de encabezado en la tabla.
    
    echo "<tr><td>Nombre:</td><td>$nombre</td></tr>";//tr -> Define una fila en la tabla
    echo "<tr><td>Apellidos:</td><td>$apellidos</td></tr>";// td -> Define una celda de datos en la tabla.
    echo "<tr><td>Población:</td><td>$poblacion</td></tr>";
    echo "<tr><td>Edad:</td><td>$edad</td></tr>";
    echo "<tr><td>Ciclo:</td><td>$ciclo</td></tr>";
    echo "<tr><td>Curso:</td><td>$curso</td></tr>";
    echo "<tr><td>Módulo:</td><td>$módulo</td></tr>";

    echo "</table>";
    ?>
</body>


</html>

