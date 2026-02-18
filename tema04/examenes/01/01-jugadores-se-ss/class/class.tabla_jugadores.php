<?php

/*
    clase: class.tabla_jugadores.php
    descripcion: define la clase que va a contener el array de objetos de la clase jugadores.
*/


class Class_tabla_jugadores{

    public $tabla;

    function __construct(

        $tabla = [],

    ){

        $this->tabla = $tabla;


    }




    //Metodo create

    function  create(){

    }

    //Metodo read

    function  read(Class_jugador $indice){


    }

    //Metodo getEquipos
    function getEquipos(){
        $equipos = [];
        foreach ($this->tabla as $jugador) {
           
            if (!in_array($jugador->equipo_id, $equipos)) {
                $equipos[] = $jugador->equipo_id;
            }
        }
        return $equipos;
    }

    //Metodo getPosiciones
    function getPosiciones(){
        $posiciones = [];
        foreach ($this->tabla as $jugador) {
           
            foreach ($jugador->posiciones_id as $pos) {
                if (!in_array($pos, $posiciones)) {
                    $posiciones[] = $pos;
                }
            }
        }
        return $posiciones;
    }

    //Metodo getDatos
    function getDatos(){

        #Jugador1
        $this->tabla = [
            new Class_jugador(1, "Lionel Messi", [10], "Argentina", [1], "1987-06-24", 1.70, 72, 10, 120000000),
            new Class_jugador(2, "Cristiano Ronaldo", [7], "Portugal", [2], "1985-02-05", 1.87, 83, 7, 100000000),
            new Class_jugador(3, "Neymar Jr.", [11], "Brasil", [3], "1992-02-05", 1.75, 68, 11, 110000000),
            new Class_jugador(4, "Kylian Mbappé", [7], "Francia", [4], "1998-12-20", 1.78, 73, 7, 160000000),
            new Class_jugador(5, "Mohamed Salah", [11], "Egipto", [5], "1992-06-15", 1.75, 71, 11, 90000000),
            new Class_jugador(6, "Kevin De Bruyne", [17], "Bélgica", [6], "1991-06-28", 1.81, 70, 17, 110000000),
            new Class_jugador(7, "Erling Haaland", [9], "Noruega", [7], "2000-07-21", 1.94, 88, 9, 150000000)
        ];

        
        asort($jugadores);
        return $jugadores;


    }

    //Metodo mostrar_nombre_posiciones
    function mostrar_nombre_posiciones(){

    }


}