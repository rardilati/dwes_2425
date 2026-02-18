<?php 
/*
Herencia
*/



class Class_producto
{
    private $id;
    private $titulo;
    protected $precio;
    protected $nombreAutor;
    protected $apellidosAutor;

    static $portada = "Ninguna";

    function __construct(
        $id = null,
        $titulo = null,
        $precio = null,
        $nombreAutor = null,
        $apellidosAutor = null
    ) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->nombreAutor = $nombreAutor;
        $this->apellidosAutor = $apellidosAutor;
        $this->precio = $precio;
    }


    static public function metodo_estatico(): void {
        echo "esto es un metodo estatico";
        echo "Portada: " . self::$portada;
    }


    public function getNombreAutor()
    {
        return $this->nombreAutor;
    }
    public function getApellidosAutor()
    {
        return $this->apellidosAutor;
    }
    public function getTitulo()
    {
        return $this->titulo;
    }

    public function getPrecio()
    {
        return $this->precio;
    }
}
class Class_libro extends Class_producto{
    private $num_paginas;
    private $editorial;

    public function __construct(
        

        $id = null,
        $titulo = null,
        $precio = null,
        $nombreAutor = null,
        $apellidosAutor = null,
        $num_paginas = null,
        $editorial = null

    ){

        parent::__construct($id,$titulo,$precio,$nombreAutor,$apellidosAutor);
        $this->num_paginas = $num_paginas;
        $this->editorial = $editorial;


    }

    public function getResumen()
    {
        $resumen = "Titulo: " . $this->getTitulo() . ", Precio: " .$this->getPrecio();
        $resumen .= ", Autor: " . $this->getNombreAutor() . ", Núm.páginas: " . $this->getPaginas();
        $resumen .= ", Editorial: " . $this->getEditorial();
        return $resumen;
    }


    /**
     * Get the value of id
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set the value of id
     */
    public function setId($id): self
    {
        $this->id = $id;

        return $this;
    }

    /**
     * Get the value of titulo
     */
    public function getTitulo()
    {
        return $this->titulo;
    }

    /**
     * Set the value of titulo
     */
    public function setTitulo($titulo): self
    {
        $this->titulo = $titulo;

        return $this;
    }

    /**
     * Get the value of precio
     */
    public function getPrecio()
    {
        return $this->precio;
    }

    /**
     * Set the value of precio
     */
    public function setPrecio($precio): self
    {
        $this->precio = $precio;

        return $this;
    }

    /**
     * Get the value of nombreAutor
     */
    public function getNombreAutor()
    {
        return $this->nombreAutor;
    }

    /**
     * Set the value of nombreAutor
     */
    public function setNombreAutor($nombreAutor): self
    {
        $this->nombreAutor = $nombreAutor;

        return $this;
    }

    /**
     * Get the value of apellidosAutor
     */
    public function getApellidosAutor()
    {
        return $this->apellidosAutor;
    }

    /**
     * Set the value of apellidosAutor
     */
    public function setApellidosAutor($apellidosAutor): self
    {
        $this->apellidosAutor = $apellidosAutor;

        return $this;
    }

    public function muestra_libro():void {
        echo $this->getId(); //Si los pongo asi, los puedo dejar privado y no cambiarlo a protected
        echo '<BR>';
        echo $this->getTitulo();
        echo '<BR>';
        echo $this->editorial;
        echo '<BR>';
        echo $this->num_paginas;
        echo '<BR>';





    }
}