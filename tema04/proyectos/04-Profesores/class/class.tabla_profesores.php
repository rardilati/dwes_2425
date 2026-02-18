<?php

/*
    clase: class.tabla_profesos.php
    descripcion: define la clase que va a contener el array de objetos de la clase profesores.

*/

class Class_tabla_profesores
{

    public $tabla;

    public function __construct()
    {

        $this->tabla = [];
    }

    //Método getEspecialidades ->  array con todas las especialidades
    public function getEspecialidades()
    {

        $especialidades = [
            "Literatura Española",
            "Ciencias Sociales",
            "Matemáticas",
            "Ciencias de la Salud",
            "Ingeniería",
            "Tecnología",
            "Humanidades",
            "Artes",
            "Informática",
            "Religión",
            "Inglés"

        ];

        asort($especialidades);
        return $especialidades;
    }


    //Método getAsignaturas ->  array con todas las asignaturas

    public function getAsignaturas()
    {

        $asignaturas = [

            "Sistemas informáticos",
            "Bases de datos",
            "Programación",
            "Lenguajes de marcas y sistemas de gestión de información",
            "Entorno de desarrollo",
            "Desarrollo web en entorno cliente(JavaScript, HTML, CSS)",
            "Desarrollo web en entorno servidor (PHP, Node.js, u otros)",
            "Despliegue de aplicaciones web",
            "Diseño de interfaces web",
            "Empresa e iniciativa emprendedora",
            "Formación y orientación laboral",
            "Proyecto de desarrollo de aplicaciones web",
            "Inglés Técnico",
            "Francés",
            "Matemáticas",
            "Química",
            "Estadistica",
            "Biología",
            "Literatura Clasica",
            "Historia del arte"

        ];

        asort($asignaturas);
        return $asignaturas;
    }


    //Metodo getDatos -> genera la tabla con los datos de los profesores
    public function getDatos()
    {

        #Profesor 1
        $profesor = new Class_profesor(
            1,
            "Lorenzo",
            "Gómez Pérez",
            "NRP001",
            "1980-05-15",
            "Jerez de la Frontera",
            8, //Informatica
            ["Programación", "Bases de datos"]

        );

        # Añado el objeto a la tabla
        $this->tabla[] = $profesor;

        #Profesor 2
        $profesor = new Class_profesor(
            2,
            "Soledad",
            "Dominguez López",
            "NRP002",
            "1975-08-20",
            "Villamartin",
            2, //Matematicas
            ["Matemáticas", "Estadística", "Quimica"]

        );

        # Añado el objeto a la tabla
        $this->tabla[] = $profesor;


        #Profesor 3
        $profesor = new Class_profesor(
            3,
            "Carolina",
            "Martin Linares",
            "NRP003",
            "1982-02-10",
            "Cádiz",
            6,//Humanidades
            ["Historia del arte", "Francés", "Inglés"]
        );

        # Añado el objeto a la tabla
        $this->tabla[] = $profesor;

        #Profesor 4
        $profesor = new Class_profesor(
            4,
            "Julian",
            "Ramos Puerto",
            "NRP004",
            "1979-02-10",
            "Ubrique",
            8, //Informatica
            ["Diseño de interfaces web", "Despliegue de aplicaciones web"]
        );

        # Añado el objeto a la tabla
        $this->tabla[] = $profesor;

        #Profesor 5
        $profesor = new Class_profesor(
            5,
            "Diego",
            "Suarez Montoya",
            "NRP004",
            "1985-02-10",
            "El bosque",
            8, //Informatica
            ["Lenguajes de marcas y sistemas de gestión de información", "Desarrollo web en entorno cliente(JavaScript, HTML, CSS)", "Entorno de desarrollo"]
        );

        # Añado el objeto a la tabla
        $this->tabla[] = $profesor;
    }


    // create() - añade un nuevo objeto de usuario a la tabla.
    public function create(Class_profesor $profesor)
    {
        $this->tabla[] = $profesor;
    }

    //read() - Devuelve un objeto usuario a partir del índice
    public function read($indice)
    {
        return $this->tabla[$indice];
    }

    //update() - Actualiza los detalles de un usuario, los parámetros son el objeto usuario y el índice.
    public function update(Class_profesor $profesor, $indice)
    {
        $this->tabla[$indice] = $profesor;
    }

    //delete() - Elimina un objeto usuario a partir del índice.
    public function delete($indice)
    {
        unset($this->tabla[$indice]);
    }

    public function mostrar_nombre_asignaturas($indices_asignaturas = []) {
          
        # Array para almacenar nombres de asignaturas
        $nombres_asignaturas = [];

        # cargo el array de asignaturas
         $asignaturas_profesor = $this->getAsignaturas();
    
        # Recorrer índices y extraer nombres
        foreach ($indices_asignaturas as $indice) {
            if (isset($asignaturas_disponibles[$indice])) {
                $nombres_asignaturas[] = $asignaturas_profesor[$indice];
            }
        }
    
        # Ordenar alfabéticamente
        asort($nombres_asignaturas);
        return $nombres_asignaturas;
    }

}
