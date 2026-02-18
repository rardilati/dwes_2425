<?php

class Noticia {

    // Atributos
    private $id;
    private $titulo;
    private $extracto;
    private $cuerpo; 
    private $autor;
    private $fechaEdicion;
    private $fotografia;
    private $epigrafe;

    // Constructor
    public function __construct() {
        $this->id = null;
        $this->titulo = null;
        $this->extracto = null;
        $this->cuerpo = []; 
        $this->autor = null;
        $this->fechaEdicion = null;
        $this->fotografia = null;
        $this->epigrafe = null;
    }

    // Getters y Setters

    public function getId() {
        return $this->id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getTitulo() {
        return $this->titulo;
    }

    public function setTitulo($titulo) {
        $this->titulo = $titulo;
    }

    public function getExtracto() {
        return $this->extracto;
    }

    public function setExtracto($extracto) {
        $this->extracto = $extracto;
    }

    public function getCuerpo() {
        return $this->cuerpo;
    }

    public function setCuerpo($cuerpo) {
        $this->cuerpo = $cuerpo;
    }

    public function getAutor() {
        return $this->autor;
    }

    public function setAutor($autor) {
        $this->autor = $autor;
    }

    public function getFechaEdicion() {
        return $this->fechaEdicion;
    }

    public function setFechaEdicion($fechaEdicion) {
        $this->fechaEdicion = $fechaEdicion;
    }

    public function getFotografia() {
        return $this->fotografia;
    }

    public function setFotografia($fotografia) {
        $this->fotografia = $fotografia;
    }

    public function getEpigrafe() {
        return $this->epigrafe;
    }

    public function setEpigrafe($epigrafe) {
        $this->epigrafe = $epigrafe;
    }

    // Método para añadir un párrafo al cuerpo de la noticia
    public function inParrafo($parrafo) {
        $this->cuerpo[] = $parrafo;
    }

    // Método para mostrar todo el texto de la noticia
    public function showTexto() {
        foreach ($this->cuerpo as $parrafo) {
            echo "<p>$parrafo</p>";
        }
    }
}
