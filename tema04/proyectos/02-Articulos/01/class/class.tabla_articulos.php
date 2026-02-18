<?php 
/*
    clase: class.tabla_articulos.php 
    descripcion: define la clase que va a contener el array de objetos de la clase articulos

*/

class Class_tabla_articulos{

    private $tabla;

    public function __construct(){
        $this->tabla = [];
    }




    /**
     * Get the value of tabla
     */
    public function getTabla()
    {
        return $this->tabla;
    }

    /**
     * Set the value of tabla
     */
    public function setTabla($tabla): self
    {
        $this->tabla = $tabla;

        return $this;
    }

    public function getMarcas() : array{
        
        $marcas = [
            'Acer',
            'Aoc',
            'Apple',
            'Xiaomi',
            'Nokia',
            'Apple',
            'Lenovo',
            'IBM'

        ];

        asort($marcas);
        return $marcas;
    }

    public function getCategorias() : array{
        
        $categorias =[
            'Portatiles',
            'PCs sobremesa',
            'Componentes',
            'Pantallas',
            'Impresoras',
            'Tablets',
            'Móviles',
            'Fotografía',
            'Imagen',
            'Almacenamiento'
        ];

        asort($categorias);
        return $categorias;
    }

    /*
        metodo: getDatos()
        descripcion: devuelve un array de objetos

    */
    public function getDatos():void{
        #Articulo
        $articulo = new Class_articulo(
            1,
            'Portatil HP MD1234',
            'HP',
            0,
            [1,2,3],
            12,
            340.50
        );

        #Añado articulo a la tabla
        $this->tabla[] = $articulo;

   
        #Articulo
        $articulo = new Class_articulo(
                2,
                'Pantalla',
                'Xiaomi',
                4,
                [2,4,1],
                200,
                90.85
        );
    
            #Añado articulo a la tabla
            $this->tabla[]= $articulo;

    }


    /*
        método: mostrar_nombre_categorias()
        descripcion: devulve un array con el nombre de las categorias
        parametros:
         - indice_categorias
    */

    public function mostrar_nombre_categorias($indice_categorias = []){
        #Creo array de nombre categoria vacio
        $nombre_categorias = [];

        #Cargo el array de categorias de los articulos
        $categorias_articulos = $this->getCategorias();

        foreach($indice_categorias as $indice_categoria){
            $nombre_categorias[] = $categorias_articulos[$indice_categoria];
        }

        #Ordeno
        asort($nombre_categorias);
        return $nombre_categorias;
    }







}