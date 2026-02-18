<?php

require 'fpdf186/fpdf.php';

class Pdf_libros extends FPDF
{



    // Encabezado de página
    public function Header()
    {
        $this->SetFont('Courier','',10);
        // Geslibros 1.0 alineado a la izquierda

         //Imprimir logo
         $this->image('images/logo.jpg',10,5,20);

        $this->Cell(0, 10, iconv('UTF-8', 'ISO-8859-1', 'Listado de Libros - Raquel 2DAW - Curso 24/25'), 'B', 1, 'C');

        // Borde inferior
        $this->Line(10, 20, 200, 20);

        $this->Ln(10);
    }

    // Pie de página
    public function Footer()
    {
        // Posición a 1.5 cm del final
        $this->SetY(-15);
        
        $this->SetFont('Arial','B', 10);
        // Número de página
        $this->Cell(0,10, iconv('UTF-8', 'ISO-8859-1', 'Página') . $this->PageNo() . '/{nb}', 'T', 0, 'C');
    }

    // Título del informe
    public function titulo()
    {
        $this->SetFont('Arial', 'B', 12);

        $this->SetFillColor(211, 110,112);

        $this->Cell(0, 10, iconv('UTF-8', 'ISO-8859-1', 'Listado de Libros'), 0, 1, 'C', 1);
        //Imprimir imagen
        $this->image('images/Libros.jpg',10, 43, 190, 70);

        $this->Ln(80);
    }

    // Cabecera del listado
    public function cabecera()
    {
        $this->SetFont('Arial', 'B', 10);

        $this->SetFillColor(128, 60, 15);

        $this->Cell(10, 10, iconv('UTF-8', 'ISO-8859-1', 'Id'), 1, 0, 'C', true);
        $this->Cell(60, 10,iconv('UTF-8', 'ISO-8859-1',  'Titulo'), 1, 0, 'C', true);
        $this->Cell(40, 10, iconv('UTF-8', 'ISO-8859-1',  'Autor'), 1, 0, 'C', true);
        $this->Cell(60, 10, iconv('UTF-8', 'ISO-8859-1', 'Editorial'), 1, 0, 'C', true);
        $this->Cell(20, 10, iconv('UTF-8', 'ISO-8859-1', 'Precio'),1, 1, 'C', true);
    }

    
    
}