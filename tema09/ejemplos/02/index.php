<?php 

/*
    Ejemplo 

    Hola Mundo fpdf

*/

//Incluimos la librería fpdf
require('fpdf186/fpdf.php');

//Creamos un objeto de la clase fpdf
$pdf = new FPDF('P','mm','A4');

//Añadimos una página
$pdf->AddPage();

//Establecemos la fuente y el tamaño
//$pdf->SetFont('Courier','B',10);
$pdf->SetFont('Courier','U',10); //Subrayado


//Escribimos en la página
$pdf->Cell(40,10,iconv('UTF-8','ISO-8859-1','Hola Mundo PDF!'));

//Cerramos  pdf
$pdf->Output();