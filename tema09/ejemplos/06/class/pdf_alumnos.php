<?php

class Pdf_alumnos extends FPDF
{
    public function Header()
    {

        //Select Courier normal tamaño 9
        $this->SetFont('Courier', '', 9);

        //Imprimir logo
        $this->image('images/logo.jpg',10,5,20);

        //Celda
        $this->Cell(0, 10, iconv('UTF-8', 'ISO-8859-1', 'Listado de Alumnos - 2DAW - Curso 24/25'), 'B', 1, 'C');

        //Salto de linea
        $this->Ln(10);
    }


    public function Footer(){

        $this->setY(-10);

        $this->SetFont('Arial','B', 10);

        $this->Cell(0,10, iconv('UTF-8', 'ISO-8859-1', 'Página') . $this->PageNo() . '/{nb}', 'T', 0, 'C');
    }


    
    public function titulo()
    {
        //Establecemos la fuente y el tamaño
        $this->SetFont('Courier', 'B', 10);

        //Color de Fondo
        $this->SetFillColor(200, 220, 255);


        //Escribimos el titulo
        $this->Cell(0, 10, iconv('UTF-8', 'ISO-8859-1', 'Listado de alumnos'), 0, 1, 'C', 1);

        //Imprimir imagen
        $this->image('images/contraste.png',65, 43, 60);

        //Dejar un espacio
        $this->Ln(40 + 10);

        
    }


    public function cabecera()
    {

        //Sombreado de fondo de celda
        $this->SetFillColor(240, 120, 10);

        //Escribimos los nombres de las columnas
        $this->Cell(10, 10, iconv('UTF-8', 'ISO-8859-1', '#'), 1, 0, 'C');
        $this->Cell(60, 10, iconv('UTF-8', 'ISO-8859-1', 'Nombre'), 1, 0, 'L', 1);
        $this->Cell(80, 10, iconv('UTF-8', 'ISO-8859-1', 'Apellidos'), 1, 0, 'L', 1);
        $this->Cell(20, 10, iconv('UTF-8', 'ISO-8859-1', 'Curso'), 1, 0, 'L', 1);
        $this->Cell(20, 10, iconv('UTF-8', 'ISO-8859-1', 'Edad'), 1, 1, 'R', 1);

    }

}