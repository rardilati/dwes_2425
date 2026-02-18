<?php 

/*
    Ejemplo 

    Hola Mundo fpdf

*/

//Generar un array de datos alumnos
//id, nombre, apellidos, edad, curso
$alumnos = [
    [1, 'Juan', 'García', 18, 'DAW'],
    [2, 'Ana', 'López', 19, 'DAW'],
    [3, 'Pedro', 'Martínez', 20, 'DAW'],
    [4, 'María', 'Gómez', 21, 'DAW'],
    [5, 'Luis', 'Rodríguez', 22, 'DAW'],
    [6, 'Carmen', 'Sánchez', 23, 'DAW'],
    [7, 'Javier', 'Fernández', 24, 'DAW'],
    [8, 'Raquel', 'González', 25, 'DAW'],
    [9, 'Sara', 'Jiménez', 26, 'DAW'],
    [10, 'Pablo', 'Pérez', 27, 'DAW'],
    
];
//Incluimos la librería fpdf
require('fpdf186/fpdf.php');

//Creamos un objeto de la clase fpdf
$pdf = new FPDF('P','mm','A4');

//Añadimos una página
$pdf->AddPage();

//Establecemos la fuente y el tamaño
$pdf->SetFont('Courier','B',10);

//Color de Fondo
$pdf->SetFillColor(200,220,255);



//Escribimos el titulo
$pdf ->Cell(0,10,iconv('UTF-8','ISO-8859-1','Listado de alumnos'),0,1,'C',1);


//Dejar un espacio
$pdf->Ln(10);

//Escribimos los nombres de las columnas
$pdf->Cell(10,10,iconv('UTF-8','ISO-8859-1','#'),1,0,'C');
$pdf->Cell(60,10,iconv('UTF-8','ISO-8859-1','Nombre'),1,0,'L',1);
$pdf->Cell(80,10,iconv('UTF-8','ISO-8859-1','Apellidos'),1,0,'L',1);
$pdf->Cell(20,10,iconv('UTF-8','ISO-8859-1','Curso'),1,0,'L',1);
$pdf->Cell(20,10,iconv('UTF-8','ISO-8859-1','Edad'),1,1,'R',1);

$pdf->SetFont('Courier','',10);
//Fondo lineas pares
$pdf->SetFillColor(205,205,205);

$fondo = false;
//Escribimos los datos de los alumnos
foreach($alumnos as $alumno){
    $pdf->Cell(10,10,iconv('UTF-8','ISO-8859-1',$alumno[0]),1,0,'C',$fondo);
    $pdf->Cell(60,10,iconv('UTF-8','ISO-8859-1',$alumno[1]),1,0,'L',$fondo);
    $pdf->Cell(80,10,iconv('UTF-8','ISO-8859-1',$alumno[2]),1,0,'L',$fondo);    
    $pdf->Cell(20,10,iconv('UTF-8','ISO-8859-1',$alumno[4]),1,0,'L',$fondo);
    $pdf->Cell(20,10,iconv('UTF-8','ISO-8859-1',$alumno[3]),1,1,'R',$fondo);
    $fondo = !$fondo;
}



//Cerramos  pdf
$pdf->Output('I','listado_alumnos.pdf', true);