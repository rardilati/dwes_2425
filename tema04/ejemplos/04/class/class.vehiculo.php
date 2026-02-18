<?php

/*

Clase: class.vehiculo.php
Descripcion: definición de la clase vehiculo
autor:
version:
fecha:
 */

class Class_vehiculo
{

    #Propiedades o atributos de la clase
    private $matricula;
    private $velocidad;


    # Métodos o funciones
    //Constructor
    //Método que se ejecuta automaticamente cuando se crea un objeto a partir de dicha clase

    public function __construct()
    {

        $this->matricula = null;
        $this->velocidad = null;

    }

    #Metodo que devuelve la propiedad matricula
    public function getMatricula()
    {

        return $this->matricula;

    }

    #Metodo que devuelve la propiedad velocidad
    public function getVelocidad()
    {

        return $this->velocidad;

    }


    #Metodo que establece la propiedad matricula
    public function setMatricula($matricula)
    {

        $this->matricula = $matricula;

    }



    #Metodo que establece la propiedad velocidad
    public function setVelocidad($velocidad)
    {

        $this->velocidad = $velocidad;

    }

    #Metodo que aumenta la velocidad
    public function aumentarVelocidad()
    {
        $this->velocidad++;
    }


    #Metodo que disminuye la velocidad
    public function disminuirVelocidad()
    {
        $this->velocidad--;
    }


    public function parar() {
        $this->velocidad = 0;
         }


}