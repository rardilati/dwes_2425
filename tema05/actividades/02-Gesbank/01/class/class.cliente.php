<?php

/*
    archivo:class.cliente.php
    titulo: define la clase cliente sin encapsulamiento
*/

class Class_cliente {
    public $id;
    public $apellidos;
    public $nombre;
    public $telefono;
    public $ciudad;
    public $dni;
    public $email;
    public $create_at;
    public $update_at;

    public function __construct($id, $apellidos, $nombre, $telefono, $ciudad, $dni, $email,) {
        $this->id = $id;
        $this->apellidos = $apellidos;
        $this->nombre = $nombre;
        $this->telefono = $telefono;
        $this->ciudad = $ciudad;
        $this->dni = $dni;
        $this->email = $email;
        
    }



}

