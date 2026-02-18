<?php

class Class_alumno {
    // Propiedades públicas
    public $id;
    public $nombre;
    public $apellidos;
    public $email;
    public $f_nacimiento;
    public $curso;
    public $asignaturas = [];

    // Constructor para inicializar los valores
    public function __construct($id, $nombre, $apellidos, $email, $f_nacimiento, $curso, $asignaturas) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->email = $email;
        $this->f_nacimiento = $f_nacimiento;
        $this->curso = $curso;
        $this->asignaturas = $asignaturas;
    }

    // Getters y Setters
    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }
    
    public function getNombre() { return $this->nombre; }
    public function setNombre($nombre) { $this->nombre = $nombre; }

    public function getApellidos() { return $this->apellidos; }
    public function setApellidos($apellidos) { $this->apellidos = $apellidos; }

    public function getEmail() { return $this->email; }
    public function setEmail($email) { $this->email = $email; }

    public function getFechaNacimiento() { return $this->f_nacimiento; }
    public function setFechaNacimiento($f_nacimiento) { $this->f_nacimiento = $f_nacimiento; }

    public function getCurso() { return $this->curso; }
    public function setCurso($curso) { $this->curso = $curso; }

    public function getAsignaturas() { return $this->asignaturas; }
    public function setAsignaturas($asignaturas) { $this->asignaturas = $asignaturas; }

    // Método para calcular la edad
    public function getEdad() {
        $fechaNacimiento = new DateTime($this->f_nacimiento);
        $hoy = new DateTime();
        $edad = $hoy->diff($fechaNacimiento);
        return $edad->y;
    }
}