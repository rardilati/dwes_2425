<?php

    /*
        archivo:class.jugador.php
        nombre: define la clase jugador sin encapsulamiento
    */

class Class_jugador{

    public $id;
    public $nombre;
    public $f_nacimiento;
    public $altura;
    public $peso;
    public $nacionalidad;
    public $num_camiseta;
    public $valor_mercado;
    public $equipo_id;
    public $posiciones_id;

    function __construct(
        
        $id = null,
        $nombre = null,
        $equipo_id = [],
        $nacionalidad = null,
        $posiciones_id = [],
        $f_nacimiento = null,
        $altura = null,
        $peso = null,
        $num_camiseta = null,
        $valor_mercado = null,
        
       

    ){

        $this->id = $id;
        $this->nombre = $nombre;
        $this->equipo_id = $equipo_id;
        $this ->nacionalidad = $nacionalidad;
        $this->posiciones_id = $posiciones_id;
        $this->f_nacimiento = $f_nacimiento;
        $this->altura = $altura;
        $this ->peso = $peso; 
        $this->num_camiseta = $num_camiseta;
        $this->valor_mercado = $valor_mercado;
        
        

    }

    //Metodo edad
    function edad(){

    }

}
