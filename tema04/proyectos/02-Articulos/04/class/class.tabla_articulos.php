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

                       # Articulo 3
        $articulo = new Class_articulo(
            3,
            'Impresora multifunción - HP',
            'DeskJet 3762',
            4,
            [2, 4, 1],
            2000,
            69
        );

        # Añadir artículo a la tabla
        $this->tabla[] = $articulo;

        # Articulo 4
        $articulo = new Class_articulo(
            4,
            'TV LED 40" - Thomson 40FE5606 - Full HD',
            'Thomson 40FE5606',
            3,
            [1, 3, 4],
            300,
            259
        );

         # Añadir artículo a la tabla
         $this->tabla[] = $articulo;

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



    /*

        metodo: create()
        descripcion: permite añadir un objeto de la clase articulo a la tabla
        parametros:
            - $articulo - objeto de la clase articulo 

    */

    public function create(Class_articulo $aritculo){
        $this->tabla[] = $aritculo;
    }


    /*
        método: read()
        descripcion: permite obtener el objeto de la clase articulo correspondiente a un indice
        de la tabla
        parametros:
         -$indice - indice de la tabla

    */

    public function read($indice){
        return $this->tabla[$indice];
    }
    /*
        método: update()
        descripcion: permite actualizar los detalles de un articulo en l tabla

        parametros:
        - $articulo - objeto de la clase articulo, con los detalles actualizados 
        - $indice - indice de la tabla

    */

    public function update(Class_articulo $articulo,$indice){
        $this->tabla[$indice] = $articulo;
    }

     /*
        método: delete()
        descripcion: permite eliminar un articulo de la tabla
        parametros:
       
        - $indice - indice de la tabla en la que se encuentra

    */

    public function delete($indice){
        unset($this->tabla[$indice]);
    }

}