<?php

/*
    archivo:class.alumno.php
    titulo: define la clase alumno sin encapsulamiento
*/

class Class_alumno
{

    public $id;
    public $apellidos;
    public $nombre;

    public $telefono;
    public $ciudad;
    public $dni;
    public $email;
   
   

    public function __construct(
        $id = null,
        $apellidos = null,
        $nombre = null,
        $telefono = null,
        $ciudad = null,
        $email = null,              
        $dni = null,
       
    ) {
        $this->id = $id;
        $this->apellidos = $apellidos;
        $this->nombre = $nombre;
        $this->telefono = $telefono;
        $this->ciudad = $ciudad;
        $this->email = $email;      
        $this->dni = $dni;
        
    }

    
}

