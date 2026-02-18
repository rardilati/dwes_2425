<?php

class Class_tabla_alumnos
{
    private $tabla = [];

    // Constructor: inicializa la tabla con algunos datos
    public function __construct()
    {
        $this->tabla = [];
    }

    // Métodos de la clase
    public function getTabla()
    {
        return $this->tabla;
    }
    public function setTabla($tabla)
    {
        $this->tabla = $tabla;
    }

    public function create(Class_alumno $alumno)
    {
        $this->tabla[] = $alumno;
    }

    public function read($indice)
    {
        return $this->tabla[$indice];
    }

    public function update(Class_alumno $alumno, $indice)
    {
        $this->tabla[$indice] = $alumno;
    }

    public function delete($indice) {
        if (isset($this->tabla[$indice])) {
            unset($this->tabla[$indice]); // Elimina el alumno del array
            $this->tabla = array_values($this->tabla); 
        }
    }

    public function getAlumnos()
    {
        return $this->tabla;
    }

    public function getCursos()
    {
        $curso = [

            '1SMR',
            '2SMR',
            '1DAW',
            '2DAW',
            '1AD',
            '2AD'

        ];

        asort($curso);
        return $curso;
    }

    public function getAsignaturas()
    {
        $asignaturas = [

            'DWES',
            'DWEC',
            'Despliegue Aplicaciones',
            'HLC',
            'EINEM',
            'Diseño Interfaces'

        ];

        asort($asignaturas);
        return $asignaturas;
    }

    public function getDatos(): void
    {
        #Alumno
        $alumno = new Class_alumno(
            1,
            "Laura",
            "García Pérez",
            "laura.garcia@gmail.com",
            "2002-05-14",
            "1DAW",
            ["DWES", "DWEC", "HLC"]
        );

        #Añado alumno a la tabla
        $this->tabla[] = $alumno;

        #Alumno
        $alumno = new Class_alumno(
            2,
            "Carlos",
            "Martínez López",
            "carlos.martinez@gmail.com",
            "2001-03-22",
            "2SMR",
            ["EINEM", "Despliegue Aplicaciones"]
        );

        #Añado alumno a la tabla
        $this->tabla[] = $alumno;


        #Alumno
        $alumno = new Class_alumno(
            3,
            "Ana",
            "Hernández Ruiz",
            "ana.hernandez@gmail.com",
            "2003-09-10",
            "1AD",
            ["Diseño Interfaces", "DWES"]
        );

        #Añado alumno a la tabla
        $this->tabla[] = $alumno;




        #Alumno
        $alumno = new Class_alumno(
            4,
            "David",
            "López Fernández",
            "david.lopez@gmail.com",
            "2000-12-02",
            "2DAW",
            ["DWEC", "Despliegue Aplicaciones", "HLC"]
        );

        #Añado alumno a la tabla
        $this->tabla[] = $alumno;



        #Alumno
        $alumno = new Class_alumno(
            5,
            "Luis",
            "Rodríguez Pérez",
            "luis.rodriguez@gmail.com",
            "2002-11-05",
            "2AD",
            ["DWES", "DWEC", "HLC"]
        );

        #Añado alumno a la tabla
        $this->tabla[] = $alumno;
    }
}
