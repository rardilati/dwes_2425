<?php

class Libro extends Controller
{

    function __construct()
    {

        parent::__construct();
    }

    /*
        Método principal

        Se  carga siempre que la url contenga sólo el primer parámetro

        url: /libro
    */
    public function render()
    {
        //Inicio o continuo la sesión
        @session_start();

        //Compruebo si hay mensajes de exito
        if (isset($_SESSION['mensaje'])) {

            //Asigno el mensaje a la vista
            $this->view->mensaje = $_SESSION['mensaje'];

            //Elimino la variable de sesión mensaje
            unset($_SESSION['mensaje']);
        }

        // Creo la propiedad title de la vista
        $this->view->title = "Gestión de Libros";

        // Creo la propiedad libros para usar en la vista
        $this->view->libros = $this->model->get();

        $this->view->render('libro/main/index');
    }

    /*
        Método nuevo()

        Muestra el formulario que permite añadir nuevo libro

        url asociada: /libro/nuevo
    */
    public function nuevo()
    {

        //Inicio o continuo la sesión
        @session_start();

        //Creo un token CSRF
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        //Crear un objeto vacio de la clase libro
        $this->view->libro = new ClassLibro();
        
        //Compruebo si hay errores en la validación
        if (isset($_SESSION['error'])) {

            //Creo la propiedad error en la vista
            $this->view->errores = $_SESSION['errores'];

            //Creo la propiedad libro en la vista
            $this->view->libro = $_SESSION['libro'];

            //Creo la propiedad mensaje error
            $this->view->mensaje_error = "Error en el formulario";

            //Elimino la variable de sesión errores
            unset($_SESSION['error']);

            //Elimino la variable de sesión libro
            unset($_SESSION['libro']);
        }

        // Creo la propiead título
        $this->view->title = "Añadir - Gestión de Libros";

         // Creo la propiedad generos en la vista
         $this->view->generos = $this->model->get_generos();

        // Creo la propiedad autores en la vista
        $this->view->autores = $this->model->get_autores();

         // Creo la propiedad editoriales en la vista
         $this->view->editoriales = $this->model->get_editoriales();

        // Cargo la vista asociada a este método
        $this->view->render('libro/nuevo/index');
    }

    /*
        Método create()

        Permite añadir nuevo libro al formulario

        url asociada: /libro/create
        POST: detalles del libro
    */
    public function create()
    {

        //Inicio o continuo la sesión
        @session_start();

        //Validacion CSRF
        if(!hash_equals($_SESSION['csrf_token'],$_POST['csrf_token'])){
            die('Petición no válida');
        }

        // Recogemos los detalles del formulario
        //Prevenir ataques XSS
        $titulo = filter_var($_POST['titulo'] ??= '',FILTER_SANITIZE_SPECIAL_CHARS);
        $autor_id = filter_var( $_POST['autor_id'] ??= '',FILTER_SANITIZE_NUMBER_INT);
        $editorial_id = filter_var( $_POST['editorial_id'] ??= '',FILTER_SANITIZE_NUMBER_INT);
        $precio = filter_var($_POST['precio'] ??= '',FILTER_SANITIZE_NUMBER_INT);
        $stock = filter_var($_POST['stock'] ??= '',FILTER_SANITIZE_NUMBER_INT);
        $fecha_edicion = filter_var( $_POST['fecha_edicion'] ??= '',FILTER_SANITIZE_SPECIAL_CHARS);
        $isbn = filter_var($_POST['isbn'] ??= '',FILTER_SANITIZE_NUMBER_INT);
        $generos_id =filter_var($_POST['generos_id'] ??= '',FILTER_SANITIZE_NUMBER_INT);

        // Creamos un objeto de la clase libro
        $libro = new ClassLibro(
            null,
            $titulo,
            $precio,
            $stock,
            $fecha_edicion,
            $isbn,
            $autor_id,
            $editorial_id,
            $generos_id
        );

        // Creo un array para almacenar los errores
        $error = [];

        //Validar titulo
        //Regla: Obligatorio
        if (empty($titulo)) {
            $error['titulo'] = "El título es obligatorio";
        }

        //Validar autor
        //Regla: Obligatorio, numerico, clave ajena
        if (empty($autor_id)) {
            $error['autor_id'] = "El autor es obligatorio";
        }else if(!filter_var($autor_id,FILTER_VALIDATE_INT)){
            $error['autor_id'] = "El formato no es correcto";
        }else if(!$this->model->validateForeignKeyAutor($autor_id)){
            $error['autor_id'] = "El autor no existe";
        }

        //Validar editorial
        //Regla: Obligatorio, numerico, clave ajena
        if (empty($editorial_id)) {
            $error['editorial_id'] = "La editorial es obligatoria";
        }else if(!filter_var($editorial_id,FILTER_VALIDATE_INT)){
            $error['editorial_id'] = "El formato no es correcto";
        }else if(!$this->model->validateForeignKeyEditorial($editorial_id)){
            $error['editorial_id'] = "La editorial no existe";
        }

        //Validar precio
        //Regla: Obligatorio
        if (!filter_var($precio, FILTER_VALIDATE_INT) || $precio <= 0) {
            $error['precio'] = "El precio debe ser un número positivo";
        }

        //Validar stock
        //Regla : opcional

        //Validar fecha edición
        //Regla: Obligatorio, formato fecha
        if (empty($fecha_edicion)) {
            $error['fecha_edicion'] = "La fecha de edición es obligatoria";
        }else{
            $fecha = DateTime::createFromFormat('Y-m-d',$fecha_edicion);
            if(!$fecha){
                $error['fecha_edicion'] = "El formato de la fecha no es correcto";
            }
        }

        //Validar ISBN
        //Regla: Obligatorio, formato isbn, 13 digitos, valor único
        if (empty($isbn)) {
            $error['isbn'] = "El ISBN es obligatorio";
        }else if(!filter_var($isbn,FILTER_VALIDATE_INT)){
            $error['isbn'] = "El formato no es correcto";
        }else if(strlen($isbn) != 13){
            $error['isbn'] = "El ISBN debe tener 13 digitos";
        }else if($this->model->validateIsbn($isbn)){
            $error['isbn'] = "El ISBN ya existe";
        }

        //Validar generos
        //Regla: Obligatorio, numerico
        if (empty($_POST['generos_id'])) {
            $error['generos_id'] = "Debes seleccionar al menos un género.";
        } else {
            // Verificar que todos los valores son numéricos
            $generos_id_array = $_POST['generos_id']; 
            foreach ($generos_id_array as $genero_id) {
                if (!filter_var($genero_id, FILTER_VALIDATE_INT)) {
                    $error['generos_id'] = "Todos los géneros seleccionados deben ser numéricos.";
                    break;
                }
        
                // Verificar que el género existe en la base de datos
                if (!$this->model->validateForeignKeyGenero($genero_id)) {
                    $error['generos_id'] = "Uno o más géneros seleccionados no son válidos.";
                    break;
                }
            }
        
            // Si no hay errores, convierte los géneros a una cadena separada por comas
            if (!isset($error['generos_id'])) {
                $generos_id = implode(',', $generos_id_array);
            }
        }

        // Si hay errores
        if (!empty($error)) {

            // Formulario no ha sido validado
            // Tengo que redireccionar al formulario de nuevo
        

        // Creo la variable de sessión libro con los datos del formulario
        $_SESSION['libro'] = $libro;

        // Creo la variable de sessión error con los errores
        $_SESSION['error'] = $error;

        // redireciona al formulario de nuevo
        header('location:' . URL . 'libro/nuevo');
        exit();
        }


        // Añadimos libro a la tabla
        $this->model->create($libro);

        // Genero mensaje de éxito
        $_SESSION['mensaje'] = 'Libro añadido con éxito';

        // Redirecciono al controlador principal de libro
        header('location:' . URL . 'libro');
        exit();


    }

    /*
        Método editar()

        Muestra el formulario que permite editar los detalles de un libro

        url asociada: /libro/editar/id

        @param int $id: id del libro a editar

    */
    function editar($param = [])
    {

        # obtengo el id del libro que voy a editar
        $id = $param[0];

        # asigno id a una propiedad de la vista
        $this->view->id = $id;

        # title
        $this->view->title = "Formulario Editar - Gestión de Libros";

        # obtener objeto de la clase libro con el id pasado
        // Necesito crear el método read en el modelo
        $this->view->libro = $this->model->read($id);
        $this->view->libro->generos_id = explode(',',$this->view->libro->generos_id);

        # obtener los generos, los autores y las editoriales
        $this->view->generos = $this->model->get_generos();

        $this->view->autores = $this->model->get_autores();

        $this->view->editoriales = $this->model->get_editoriales();

        # cargo la vista
        $this->view->render('libro/editar/index');
    }

    /*
        Método update()

        Actualiza los detalles de un libro

        url asociada: /libro/update/id

        POST: detalles del libro

        @param int $id: id del libro a editar
    */
    public function update($param = [])
    {

        # Cargo id del libro
        $id = $param[0];

        // Recogemos los detalles del formulario
        $titulo = $_POST['titulo'];
        $autor_id = $_POST['autor_id'];
        $editorial_id = $_POST['editorial_id'];
        $precio = $_POST['precio'];
        $stock = $_POST['stock'];
        $fecha_edicion = $_POST['fecha_edicion'];
        $isbn = $_POST['isbn'];
        $generos_id =  implode(',',$_POST['generos_id']);

        # Con los detalles formulario creo objeto alumno
        $libro = new ClassLibro(
            null,
            $titulo,
            $precio,
            $stock,
            $fecha_edicion,
            $isbn,
            $autor_id,
            $editorial_id,
            $generos_id
        );

        # Actualizo base  de datos
        // Necesito crear el método update en el modelo
        $this->model->update($libro, $id);

        # Cargo el controlador principal de libro
        header('location:' . URL . 'libro');
    }

    /*
        Método eliminar()

        Borra un libro de la base de datos

        url asociada: /libro/eliminar/id

        @param
            :int $id: id del libro a eliminar
    */
    public function eliminar($param = [])
    {

        # Cargo id del libro
        $id = $param[0];

        # Elimino libro de la base de datos
        // Necesito crear el método delete en el modelo
        $this->model->delete($id);

        # Cargo el controlador principal de libro
        header('location:' . URL . 'libro');
    }

    /*
        Método mostrar()

        Muestra los detalles de un libro

        url asociada: /libro/mostrar/id

        @param
            :int $id: id del libro a mostrar
    */
    public function mostrar($param = [])
    {

        # Cargo id del libro
        $id = $param[0];

        # Cargo el título
        $this->view->title = "Mostrar - Gestión de Libros";

        # Obtengo los detalles del libro mediante el método read del modelo
        $this->view->libro = $this->model->read($id);

        # obtener los generos, los autores y las editoriales
        $this->view->generos = $this->model->get_generos();

        $this->view->autores = $this->model->get_autores();

        $this->view->editoriales = $this->model->get_editoriales();

        # Cargo la vista
        $this->view->render('libro/mostrar/index');
    }

    /*
        Método filtrar()

        Busca un libro en la base de datos

        url asociada: /libro/filtrar/expresion

        GET: 
            - expresion de búsqueda

        DEVUELVE:
            - PDOStatement con los libros que coinciden con la expresión de búsqueda
    */
    public function filtrar()
    {

        # Obtengo la expresión de búsqueda
        $expresion = $_GET['expresion'];

        # Cargo el título
        $this->view->title = "Filtrar por: {$expresion} - Gestión de Libros";

        

        # Obtengo los libros que coinciden con la expresión de búsqueda
        $this->view->libros = $this->model->filter($expresion);

        # Cargo la vista
        $this->view->render('libro/main/index');
    }

    /*
        Método ordenar()

        Ordena los libros de la base de datos

        url asociada: /libro/ordenar/id

        @param
            :int $id: id del campo por el que se ordenarán los libros
    */
    public function ordenar($param = [])
    {

        # Criterios de ordenación
        $criterio = [
            1 => 'ID',
            2 => 'Titulo',
            3 => 'Autor',
            4 => 'Editorial',
            5 => 'Generos',
            6 => 'Stock',
            7 => 'Precio'
        ];

        # Obtengo el id del campo por el que se ordenarán los libros
        $id = $param[0];


        # Cargo el título
        $this->view->title = "Ordenar por {$criterio[$id]} - Gestión de Libros";

        # Obtengo los libros ordenados por el campo id
        $this->view->libros = $this->model->order($id);

        # Cargo la vista
        $this->view->render('libro/main/index');
    }
}
