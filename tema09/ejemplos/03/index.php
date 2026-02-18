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
$pdf->SetFont('Courier','B',10);

//Linea 1 que abarque todo el ancho de la página
$pdf->Cell(0,10,iconv('UTF-8','ISO-8859-1','¡Hola Mundo PDF!'),1,1);


//Escribimos en la página
$pdf->Cell(40,10,iconv('UTF-8','ISO-8859-1','¡Hola Mundo PDF!'),1);
$pdf->Cell(40,10,iconv('UTF-8','ISO-8859-1','¡Me llamo Raquel!'),1);
$pdf->Cell(0,10,iconv('UTF-8','ISO-8859-1','Es Viernes ,y estamos a sexta hora'),1,1);

//Linea 2
$pdf->Cell(40,10,iconv('UTF-8','ISO-8859-1','¡Hola Mundo PDF!'),1);
$pdf->Cell(40,10,iconv('UTF-8','ISO-8859-1','¡Me llamo Raquel!'),1);
$pdf->Cell(0,10,iconv('UTF-8','ISO-8859-1','Clase de DAW viernes a última hora'),1,1,'R');

//Cerramos  pdf
$pdf->Output('D','informe.pdf', true);