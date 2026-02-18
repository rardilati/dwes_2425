<?php

class Libro extends Controller
{

    function __construct()
    {

        parent::__construct();
    }

    /*
        Método checkLogin()

        Permite checkear si el usuario está logueado, si no está logueado 
        redirecciona a la página de login

    */
    public function checkLogin()
    {

        // Comprobar si hay un usuario logueado
        if (!isset($_SESSION['user_id'])) {
            // Genero mensaje error
            $_SESSION['mensaje_error'] = 'Acceso denegado';
            header('location:' . URL . 'auth/login');
            exit();
        }
    }

    /*
        Método checkPermissions()

        Permite checkear si el usuario tiene permisos suficientes para acceder a una página

        @param
            - array $roles: roles permitidos
    */
    public function checkPermissions($priviliges)
    {

        // Comprobar si el usuario tiene permisos
        if (!in_array($_SESSION['role_id'], $priviliges)) {
            // Genero mensaje error
            $_SESSION['mensaje_error'] = 'Acceso denegado. No tiene permisos suficientes';
            header('location:' . URL . 'libro');
            exit();
        }
    }

    /*
        Método checkTokenCsrf()

        Permite checkear si el token CSRF es válido

        @param
            - string $csrf_token: token CSRF
    */
    public function checkTokenCsrf($csrf_token)
    {

        // Validación CSRF
        if (!hash_equals($_SESSION['csrf_token'], $csrf_token)) {
            require_once 'controllers/error.php';
            $controller = new Errores('Petición no válida');
            exit();
        }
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

        // Comprobar si hay un usuario logueado
        if (!isset($_SESSION['user_id'])) {
            // Genero mensaje de error
            $_SESSION['mensaje_error'] = 'Acceso denegado';
            header('location:' . URL . 'auth/login');
            exit();
        } // Comprobar si el usuario tiene permisos
        else if (!in_array($_SESSION['role_id'], $GLOBALS['libro']['main'])) {

            $_SESSION['mensaje_error'] = 'Acceso denegado. No tiene permisos suficientes';
            header('location:' . URL . 'auth/login');
            exit();
        }

        //Creo un token CSRF
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        //Compruebo si hay mensajes de exito
        if (isset($_SESSION['mensaje'])) {

            //Asigno el mensaje a la vista
            $this->view->mensaje = $_SESSION['mensaje'];

            //Elimino la variable de sesión mensaje
            unset($_SESSION['mensaje']);
        }

        // Compruebo si hay mensaje de error
        if (isset($_SESSION['mensaje_error'])) {

            // Creo la propiedad mensaje en la vista
            $this->view->mensaje_error = $_SESSION['mensaje_error'];

            // Elimino la variable de sesión mensaje
            unset($_SESSION['mensaje_error']);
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

        // Comprobar si hay un usuario logueado
        if (!isset($_SESSION['user_id'])) {
            // Genero mensaje error
            $_SESSION['mensaje_error'] = 'Acceso denegado';
            header('location:' . URL . 'auth/login');
            exit();
        }
        // Comprobar si el usuario tiene permisos
        else if (!in_array($_SESSION['role_id'], $GLOBALS['libro']['nuevo'])) {
            // Genero mensaje error
            $_SESSION['mensaje_error'] = 'Acceso denegado. No tiene permisos suficientes';
            header('location:' . URL . 'libro');
            exit();
        }

        //Creo un token CSRF
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        //Crear un objeto vacio de la clase libro
        $this->view->libro = new ClassLibro();

        //Compruebo si hay errores en la validación
        if (isset($_SESSION['error'])) {

            //Creo la propiedad error en la vista
            $this->view->error = $_SESSION['error'];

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

        // Comprobar si hay un usuario logueado
        if (!isset($_SESSION['user_id'])) {
            // Genero mensaje error
            $_SESSION['mensaje_error'] = 'Acceso denegado';
            header('location:' . URL . 'auth/login');
            exit();
        }
        // Comprobar si el usuario tiene permisos
        else if (!in_array($_SESSION['role_id'], $GLOBALS['libro']['nuevo'])) {
            // Genero mensaje error
            $_SESSION['mensaje_error'] = 'Acceso denegado. No tiene permisos suficientes';
            header('location:' . URL . 'libro');
            exit();
        }

        //Validacion CSRF
        if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
            // require_once 'controllers/error.php';
            // $controller = new Errores('Petición no válida');
            // exit();

            header('location:' . URL . 'errores');
            exit();
        }

        // Recogemos los detalles del formulario
        //Prevenir ataques XSS
        $titulo = filter_var($_POST['titulo'] ??= '', FILTER_SANITIZE_SPECIAL_CHARS);
        $autor_id = filter_var($_POST['autor_id'] ??= '', FILTER_SANITIZE_NUMBER_INT);
        $editorial_id = filter_var($_POST['editorial_id'] ??= '', FILTER_SANITIZE_NUMBER_INT);
        $precio = filter_var($_POST['precio'] ??= '', FILTER_SANITIZE_SPECIAL_CHARS);
        $stock = filter_var($_POST['stock'] ??= '', FILTER_SANITIZE_NUMBER_INT);
        $fecha_edicion = filter_var($_POST['fecha_edicion'] ??= '', FILTER_SANITIZE_SPECIAL_CHARS);
        $isbn = filter_var($_POST['isbn'] ??= '', FILTER_SANITIZE_NUMBER_INT);
        $generos_id = implode(',', $_POST['generos_id'] ??= '');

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
        } else if (!filter_var($autor_id, FILTER_VALIDATE_INT)) {
            $error['autor_id'] = "El formato no es correcto";
        } else if (!$this->model->validateForeignKeyAutor($autor_id)) {
            $error['autor_id'] = "El autor no existe";
        }

        //Validar editorial
        //Regla: Obligatorio, numerico, clave ajena
        if (empty($editorial_id)) {
            $error['editorial_id'] = "La editorial es obligatoria";
        } else if (!filter_var($editorial_id, FILTER_VALIDATE_INT)) {
            $error['editorial_id'] = "El formato no es correcto";
        } else if (!$this->model->validateForeignKeyEditorial($editorial_id)) {
            $error['editorial_id'] = "La editorial no existe";
        }

        //Validar precio
        //Regla: Obligatorio

        if (empty($precio)) {
            $error['precio'] = 'El precio es obligatorio';
        }

        //Validar stock
        //Regla : opcional

        //Validar fecha edición
        //Regla: Obligatorio, formato fecha
        if (empty($fecha_edicion)) {
            $error['fecha_edicion'] = "La fecha de edición es obligatoria";
        } else {
            $fecha = DateTime::createFromFormat('Y-m-d', $fecha_edicion);
            if (!$fecha) {
                $error['fecha_edicion'] = "El formato de la fecha no es correcto";
            }
        }

        //Validar ISBN
        //Regla: Obligatorio, formato isbn, 13 digitos, valor único
        $options = [
            'options' => [
                'regexp' => '/^\d{13}$/'
            ]
        ];

        
        if (empty($isbn)) {
            $error['isbn'] = "El ISBN es obligatorio";
        } else if (!filter_var($isbn, FILTER_VALIDATE_INT, $options)) {
            $error['isbn'] = "El formato no es correcto";
        } else if (strlen($isbn) != 13) {
            $error['isbn'] = "El ISBN debe tener 13 digitos";
        } else if ($this->model->validateIsbn($isbn)) {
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
        }

        // Si hay errores
        if (!empty($error)) {

            // Formulario no ha sido validado
            // Tengo que redireccionar al formulario de nuevo

            // Los géneros se conviertieron en un string, ahora pasan a ser un array
            $libro->generos_id = $_POST['generos_id'];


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

        //Inicio o continuo la sesión
        @session_start();

        // Comprobar si hay un usuario logueado
        if (!isset($_SESSION['user_id'])) {
            // Genero mensaje error
            $_SESSION['mensaje_error'] = 'Acceso denegado';
            header('location:' . URL . 'auth/login');
            exit();
        }
        // Comprobar si el usuario tiene permisos
        else if (!in_array($_SESSION['role_id'], $GLOBALS['libro']['editar'])) {
            // Genero mensaje error
            $_SESSION['mensaje_error'] = 'Acceso denegado. No tiene permisos suficientes';
            header('location:' . URL . 'libro');
            exit();
        }


        // obtengo el id del libro que voy a editar
        $this->view->id = htmlspecialchars($param[0]);

        # obtengo el token CSRF
        $this->view->csrf_token = $param[1];

        //Validacion CSRF
        if (!hash_equals($_SESSION['csrf_token'], $this->view->csrf_token)) {
            require_once 'controllers/error.php';
            $controller = new Errores('Petición no válida');
            exit();
        }

        //obtengo objeto de la clase libro con el id asociado
        $this->view->libro = $this->model->read($this->view->id);

        //Compruebo si hay errores en la validación
        if (isset($_SESSION['error'])) {

            //Creo la propiedad error en la vista
            $this->view->error = $_SESSION['error'];

            //Creo la propiedad libro en la vista
            $this->view->libro = $_SESSION['libro'];

            //Creo la propiedad mensaje error
            $this->view->mensaje_error = "Error en el formulario";

            //Elimino la variable de sesión error
            unset($_SESSION['error']);

            //Elimino la variable de sesión libro
            unset($_SESSION['libro']);
        }



        // title
        $this->view->title = "Formulario Editar - Gestión de Libros";

        // obtener objeto de la clase libro con el id pasado
        $this->view->libro = $this->model->read($this->view->id);

        // Asegúrate de que generos_id sea un array
        $this->view->libro->generos_id = explode(',', $this->view->libro->generos_id);

        $this->view->generos = $this->model->get_generos();
        $this->view->autores = $this->model->get_autores();
        $this->view->editoriales = $this->model->get_editoriales();

        // cargo la vista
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

       //Inicio o continuo la sesión
       @session_start();

       // Comprobar si hay un usuario logueado
       if (!isset($_SESSION['user_id'])) {
           // Genero mensaje error
           $_SESSION['mensaje_error'] = 'Acceso denegado';
           header('location:' . URL . 'auth/login');
           exit();
       }
       // Comprobar si el usuario tiene permisos
       else if (!in_array($_SESSION['role_id'], $GLOBALS['libro']['editar'])) {
           // Genero mensaje error
           $_SESSION['mensaje_error'] = 'Acceso denegado. No tiene permisos suficientes';
           header('location:' . URL . 'libro');
           exit();
       }

       //Obtengo el id del libro que voy a editar
       $id = htmlspecialchars($param[0]);

       //Obtengo el token CSRF
       $csrf_token = $param[1];

       //Validacion CSRF
       if (!hash_equals($_SESSION['csrf_token'], $csrf_token)) {
           require_once 'controllers/error.php';
           $controller = new Errores('Petición no válida');
           exit();
       }



       // Recogemos los detalles del formulario saneados
       //Prevenir ataques XSS
       $titulo = filter_var($_POST['titulo'] ??= '', FILTER_SANITIZE_SPECIAL_CHARS);
       $autor_id = filter_var($_POST['autor_id'] ??= '', FILTER_SANITIZE_NUMBER_INT);
       $editorial_id = filter_var($_POST['editorial_id'] ??= '', FILTER_SANITIZE_NUMBER_INT);
       $precio = filter_var($_POST['precio'] ??= '', FILTER_SANITIZE_SPECIAL_CHARS);
       $stock = filter_var($_POST['stock'] ??= '', FILTER_SANITIZE_NUMBER_INT);
       $fecha_edicion = filter_var($_POST['fecha_edicion'] ??= '', FILTER_SANITIZE_SPECIAL_CHARS);
       $isbn = filter_var($_POST['isbn'] ??= '', FILTER_SANITIZE_NUMBER_INT);
       $generos_id = isset($_POST['generos_id']) ? implode(',', $_POST['generos_id']) : '';

       // Creo un  objeto de la clase libro con los detalles del formulario
       //Actualizo el libro
       $libro_form = new ClassLibro(
           $id,
           $titulo,
           $precio,
           $stock,
           $fecha_edicion,
           $isbn,
           $autor_id,
           $editorial_id,
           $generos_id
       );

       //obtengo los detalles del libro de la base de datos
       $libro = $this->model->read($id);

       //Validacion de los datos
       //Valido en caso de que haya sufrido modificaciones el campo correspondiente
       $error = [];

       //Control de cambios en los campos
       $cambios = false;

       //Validacion del titulo
       //Reglas: Obligatorio
       if (strcmp($libro->titulo, $titulo) != 0) {
           $cambios = true;
           if (empty($titulo)) {
               $error['titulo'] = "El título es obligatorio";
           }
       }

       //Validacion del autor
       //Reglas:Obligatorio, Numérico, clave ajena
       if (strcmp($libro->autor_id, $autor_id) != 0) {
           $cambios = true;
           if (empty($autor_id)) {
               $error['autor_id'] = "El autor es obligatorio";
           } else if (!filter_var($autor_id, FILTER_VALIDATE_INT)) {
               $error['autor_id'] = "El formato no es correcto";
           } else if (!$this->model->validateForeignKeyAutor($autor_id)) {
               $error['autor_id'] = "El autor no existe";
           }
       }

       //Validar editorial
       //Regla: Obligatorio, numerico, clave ajena
       if (strcmp($libro->editorial_id, $editorial_id) != 0) {
           $cambios = true;
           if (empty($editorial_id)) {
               $error['editorial_id'] = "La editorial es obligatoria";
           } else if (!filter_var($editorial_id, FILTER_VALIDATE_INT)) {
               $error['editorial_id'] = "El formato no es correcto";
           } else if (!$this->model->validateForeignKeyEditorial($editorial_id)) {
               $error['editorial_id'] = "La editorial no existe";
           }
       }

       //Validar precio
       //Regla: Obligatorio
       if (strcmp($precio, $libro->precio) != 0) {
           $cambios = true;
           if (empty($precio)) {
               $error['precio'] = 'El precio es obligatorio';
           }
       }

       //Validar stock
       //Regla : opcional

       //Validar fecha edición
       //Regla: Obligatorio, formato fecha
       if (strcmp($libro->fecha_edicion, $fecha_edicion) != 0) {
           $cambios = true;
           if (empty($fecha_edicion)) {
               $error['fecha_edicion'] = "La fecha de edición es obligatoria";
           } else {
               $fecha = DateTime::createFromFormat('Y-m-d', $fecha_edicion);
               if (!$fecha) {
                   $error['fecha_edicion'] = "El formato de la fecha no es correcto";
               }
           }
       }
        
//Validar ISBN
        //Regla: Obligatorio, formato isbn, 13 digitos, valor único
        if (strcmp($libro->isbn, $isbn) != 0) {
            $cambios = true;
            if (empty($isbn)) {
                $error['isbn'] = "El ISBN es obligatorio";
            } else if (!filter_var($isbn, FILTER_VALIDATE_INT)) {
                $error['isbn'] = "El formato no es correcto";
            } else if (strlen($isbn) != 13) {
                $error['isbn'] = "El ISBN debe tener 13 digitos";
            } else if ($this->model->validateIsbn($isbn)) {
                $error['isbn'] = "El ISBN ya existe";
            }
        }

        //Validar generos
        //Regla: Obligatorio, numerico

        if (strcmp($libro->generos_id, $generos_id) != 0) {
            $cambios = true;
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
            }
        }


        // Si hay errores
        if (!empty($error)) {

            // Los géneros se conviertieron en un string, ahora pasan a ser un array
            $libro->generos_id = $_POST['generos_id'];


            // Creo la variable de sessión libro con los datos del formulario
            $_SESSION['libro'] = $libro_form;

            // Creo la variable de sessión error con los errores
            $_SESSION['error'] = $error;

            // redireciona al formulario de nuevo
            header('location:' . URL . 'libro/editar/' . $id . '/' . $csrf_token);
            exit();
        }

        // Compruebo si ha habido cambios
        if (!$cambios) {
            // Genero mensaje de éxito
            $_SESSION['mensaje'] = 'No se han realizado cambios';

            # Cargo el controlador principal de libro
            header('location:' . URL . 'libro');
            exit();
        }

        // Necesito crear el método update en el modelo
        $this->model->update($libro_form, $id);

        // Genero mensaje de éxito
        $_SESSION['mensaje'] = 'Libro actualizado con éxito';

        # Cargo el controlador principal de libro
        header('location:' . URL . 'libro');
        exit();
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

        // inicio o continuo la sesión
        session_start();

        // Comprobar si hay un usuario logueado
        if (!isset($_SESSION['user_id'])) {
            // Genero mensaje error
            $_SESSION['mensaje_error'] = 'Acceso denegado';
            header('location:' . URL . 'auth/login');
            exit();
        }
        // Comprobar si el usuario tiene permisos
        else if (!in_array($_SESSION['role_id'], $GLOBALS['libro']['eliminar'])) {
            // Genero mensaje error
            $_SESSION['mensaje_error'] = 'Acceso denegado. No tiene permisos suficientes';
            header('location:' . URL . 'libro');
            exit();
        }

        // obtengo el id del libro que voy a eliminar
        $id = htmlspecialchars($param[0]);

        // obtengo el token CSRF
        $csrf_token = $param[1];

        // Validación CSRF
        if (!hash_equals($_SESSION['csrf_token'], $csrf_token)) {
            require_once 'controllers/error.php';
            $controller = new Errores('Petición no válida');
            exit();
        }

        // Validar id del libro
        // validateIdLibro($id) si existe devuelve TRUE
        if (!$this->model->validateIdLibro($id)) {
            // Genero mensaje de error
            $_SESSION['error'] = 'ID no válido';

            // redireciona al main de libro
            header('location:' . URL . 'libro');
            exit();
        }

        //Id ha sido validado
        //Elimino libro de la base de datos
        $this->model->delete($id);

        //Genero mensaje de éxito
        $_SESSION['mensaje'] = 'Libro eliminado con éxito';

        //Cargo el controlador principal de libro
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

        // inicio o continuo la sesión
        session_start();

        // Comprobar si hay un usuario logueado
        if (!isset($_SESSION['user_id'])) {
            // Genero mensaje error
            $_SESSION['mensaje_error'] = 'Acceso denegado';
            header('location:' . URL . 'auth/login');
            exit();
        }
        // Comprobar si el usuario tiene permisos
        else if (!in_array($_SESSION['role_id'], $GLOBALS['libro']['mostrar'])) {
            // Genero mensaje error
            $_SESSION['mensaje_error'] = 'Acceso denegado. No tiene permisos suficientes';
            header('location:' . URL . 'libro');
            exit();
        }

        // obtengo el id del libro que voy a eliminar
        $id = htmlspecialchars($param[0]);

        // obtengo el token CSRF
        $csrf_token = $param[1];

        // Validación CSRF
        if (!hash_equals($_SESSION['csrf_token'], $csrf_token)) {
            require_once 'controllers/error.php';
            $controller = new Errores('Petición no válida');
            exit();
        }

        // Validar id del libro
        // validateIdLibro($id) si existe devuelve TRUE
        if (!$this->model->validateIdLibro($id)) {
            // Genero mensaje de error
            $_SESSION['error'] = 'ID no válido';

            // redireciona al main de libro
            header('location:' . URL . 'libro');
            exit();
        }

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

        // inicio o continuo la sesión
        session_start();

        // Comprobar si hay un usuario logueado
        if (!isset($_SESSION['user_id'])) {
            // Genero mensaje error
            $_SESSION['mensaje_error'] = 'Acceso denegado';
            header('location:' . URL . 'auth/login');
            exit();
        }
        // Comprobar si el usuario tiene permisos
        else if (!in_array($_SESSION['role_id'], $GLOBALS['libro']['ordenar'])) {
            // Genero mensaje error
            $_SESSION['mensaje_error'] = 'Acceso denegado. No tiene permisos suficientes';
            header('location:' . URL . 'libro');
            exit();
        }

        # Obtengo la expresión de búsqueda
        $expresion = htmlspecialchars($_GET['expresion']);

        // obtengo el token CSRF
        $csrf_token = htmlspecialchars($_GET['csrf_token']);

        // Validación CSRF
        if (!hash_equals($_SESSION['csrf_token'], $csrf_token)) {
            require_once 'controllers/error.php';
            $controller = new Errores('Petición no válida');
            exit();
        }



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
        // inicio o continuo la sesión
        session_start();

        // Comprobar si hay un usuario logueado
        if (!isset($_SESSION['user_id'])) {
            // Genero mensaje error
            $_SESSION['mensaje_error'] = 'Acceso denegado';
            header('location:' . URL . 'auth/login');
            exit();
        }
        // Comprobar si el usuario tiene permisos
        else if (!in_array($_SESSION['role_id'], $GLOBALS['libro']['ordenar'])) {
            // Genero mensaje error
            $_SESSION['mensaje_error'] = 'Acceso denegado. No tiene permisos suficientes';
            header('location:' . URL . 'libro');
            exit();
        }

        // Obtener criterio
        $id = (int) htmlspecialchars($param[0]);

        // Obtener csrf_token
        $csrf_token = $param[1];

        // Validación CSRF
        if (!hash_equals($_SESSION['csrf_token'], $csrf_token)) {
            require_once 'controllers/error.php';
            $controller = new Errores('Petición no válida');
            exit();
        }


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


        # Cargo el título
        $this->view->title = "Ordenar por {$criterio[$id]} - Gestión de Libros";

        # Obtengo los libros ordenados por el campo id
        $this->view->libros = $this->model->order($id);

        # Cargo la vista
        $this->view->render('libro/main/index');
    }


    /*
           Método exportar()

           Permite exportar los libros a un archivo CSV

           url asociada: /libro/exportar/csv

           @param
               :string $format: formato de exportación
       */
    public function exportar($param = [])
    {
        // inicio o continuo la sesión
        session_start();

        // Validar token
        $this->checkTokenCsrf($param[1]);

        // Comprobar si hay un usuario logueado
        $this->checkLogin();

        // Comprobar si el usuario tiene permisos
        $this->checkPermissions($GLOBALS['libro']['exportar']);

        // Obtener formato
        // en nuestro caso no haría falta puesto que solo tenemos disponible csv
        $formato = $param[0];

        // Obtener libros
        $libros = $this->model->get_csv();

        // Crear archivo CSV
        $file = 'libros.csv';

        // Iniciar el buffer de salida
        ob_start();



        // Enviamos las cabeceras al navegador para empezar a descargar el archivo
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $file);
        header('Pragma: no-cache');
        header('Expires: 0');

        // Abrimos el archivo csv, con permisos de escritura
        $fichero = fopen('php://output', 'w');

        // Escribir BOM UTF-8 para compatibilidad con Excel
        fprintf($fichero, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // Escribir la cabecera del CSV
        fputcsv($fichero, ['Id','Título', 'Autor', 'Editorial', 'Géneros', 'Stock', 'Precio', 'Fecha de edición', 'ISBN'], ';');

        // Escribimos los datos del fichero csv
        foreach ($libros as $libro) {
            fputcsv($fichero, $libro, ';');
        }
        // Cerramos el fichero
        fclose($fichero);

        // Cerramos el buffer de salida y enviamos al cliente el archivo csv
        ob_end_flush();
        exit;
    }

    /*
        Método importar()

        Permite importar los libros desde un archivo CSV

        url asociada: /libro/importar/csv

        @param
            :string $format: formato de importación
    */
    public function importar($param = [])
    {
        // inicio o continuo la sesión
        session_start();

        // Validar token
        $this->checkTokenCsrf($param[1]);

        // Comprobar si hay un usuario logueado
        $this->checkLogin();

        // Comprobar si el usuario tiene permisos
        $this->checkPermissions($GLOBALS['libro']['importar']);

        // Comrpuebo si hay errores en la validación
        if (isset($_SESSION['mensaje_error'])) {

            // Creo la propiedad mensaje de error
            $this->view->mensaje_error = $_SESSION['mensaje_error'];

            // Elimino la variable de sesión error
            unset($_SESSION['mensaje_error']);
        }

        // Generar propiedad title
        $this->view->title = "Importar Libros desde fichero CSV";

        // Cargar la vista
        $this->view->render('libro/importar/index');
    }

    public function validar($param = [])
    {
        // inicio o continuo la sesión
        session_start();

        // Validar token
        $this->checkTokenCsrf($_POST['csrf_token']);

        // Comprobar si hay un usuario logueado
        $this->checkLogin();

        // Comprobar si el usuario tiene permisos
        $this->checkPermissions($GLOBALS['libro']['importar']);

        // Comprobar si se ha subido un archivo
        if (!isset($_FILES['file'])) {
            $_SESSION['mensaje_error'] = 'No se ha subido ningún archivo';
            header('location:' . URL . 'libro/importar/csv/' . $_POST['csrf_token']);
            exit();
        }

        // Comprobar si el archivo se ha subido correctamente
        if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['mensaje_error'] = 'Error al subir el archivo';
            header('location:' . URL . 'libro/importar/csv/' . $_POST['csrf_token']);
            exit();
        }

        // Verificar la extensión del archivo
        $extension = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
        if ($extension !== 'csv') {
            $_SESSION['mensaje_error'] = "El archivo debe tener extensión .csv";
            header('location:' . URL . 'libro/importar/csv/' . $_POST['csrf_token']);
            exit;
        }



        // Comprobar si el archivo es válido
        $file = $_FILES['file']['tmp_name'];

        // Abrir el archivo
        $fichero = fopen($file, 'r');

        // Leer el archivo
        $libros = [];

        // Contador de lineas
        $contador_linea = 1;

        while (($linea = fgetcsv($fichero, 0, ';')) !== FALSE) {
            $libros[] = $linea;
    
            // Validar titulo
            if (empty($linea[1])) {
                $_SESSION['mensaje_error'] = 'Línea ' . $contador_linea . ': El título no puede ser nulo';
                header('location:' . URL . 'libro/importar/csv/' . $_POST['csrf_token']);
                exit();
            }
    
            
            // Validar autor
            if (empty($linea[2])) {
                $_SESSION['mensaje_error'] = 'Línea ' . $contador_linea . ': El autor no puede ser nulo';
                header('location:' . URL . 'libro/importar/csv/' . $_POST['csrf_token']);
                exit();
            } elseif (!$this->model->validateForeignKeyAutor($linea[2])) {
                $_SESSION['mensaje_error'] = 'Línea ' . $contador_linea . ': El autor no existe';
                header('location:' . URL . 'libro/importar/csv/' . $_POST['csrf_token']);
                exit();
            }

            // Validar editorial
            if (empty($linea[3])) {
                $_SESSION['mensaje_error'] = 'Línea ' . $contador_linea . ': La editorial no puede ser nulo';
                header('location:' . URL . 'libro/importar/csv/' . $_POST['csrf_token']);
                exit();
            } elseif (!$this->model->validateForeignKeyEditorial($linea[3])) {
                $_SESSION['mensaje_error'] = 'Línea ' . $contador_linea . ': La editorial no existe';
                header('location:' . URL . 'libro/importar/csv/' . $_POST['csrf_token']);
                exit();
            }
    
            // Validar generos
            if (empty($linea[4])) {
                $_SESSION['mensaje_error'] = 'Línea ' . $contador_linea . ': Los géneros no puede ser nulo';
                header('location:' . URL . 'libro/importar/csv/' . $_POST['csrf_token']);
                exit();
            } else {
                $generos_id_array = explode(',', $linea[4]);
                foreach ($generos_id_array as $genero_id) {
                    if (!$this->model->validateForeignKeyGenero($genero_id)) {
                        $_SESSION['mensaje_error'] = 'Línea ' . $contador_linea . ': Los géneros no existen';
                        header('location:' . URL . 'libro/importar/csv/' . $_POST['csrf_token']);
                        exit();
                    }
                }
            }

            //Validar ISBN
            if (empty($linea[8])) {
                $_SESSION['mensaje_error'] = 'Línea ' . $contador_linea . ': El ISBN no puede ser nulo';
                header('location:' . URL . 'libro/importar/csv/' . $_POST['csrf_token']);
                exit();
            } elseif (strlen($linea[8]) != 13) {
                $_SESSION['mensaje_error'] = 'Línea ' . $contador_linea . ': El ISBN debe tener 13 digitos';
                header('location:' . URL . 'libro/importar/csv/' . $_POST['csrf_token']);
                exit();
            } elseif ($this->model->validateIsbn($linea[8])) {
                $_SESSION['mensaje_error'] = 'Línea ' . $contador_linea . ': El ISBN ya existe';
                header('location:' . URL . 'libro/importar/csv/' . $_POST['csrf_token']);
                exit();
            }

    
        }

        
    
        // Cerrar el archivo
        fclose($fichero);
    
        // Importar los libros
        $count = $this->model->import($libros);
    
        // Genero mensaje de éxito
        $_SESSION['mensaje'] = $count . ' libros importados con éxito';
    
        // redireciona al main de libro
        header('location:' . URL . 'libro');
        exit();
    }



    //Metodo para generar PDF

    public function pdf()
    {
        require_once 'fpdf186/fpdf.php';
        require_once 'class/pdf_libros.php';

        // Crear un nuevo objeto Pdf_libros
        $pdf = new Pdf_libros('P', 'mm', 'A4');

        // Imprimir número de página actual
        $pdf->AliasNbPages();

        // Añadimos una página
        $pdf->AddPage();

        // Añadimos el título
        $pdf->titulo();

        // Añadimos la cabecera del listado
        $pdf->cabecera();


        // Obtenemos los libros
        $libros = $this->model->get();

        $pdf->SetFont('Courier', '', 8);

        $fondo = false;

        $pdf->SetFillColor(238, 208, 157);

        foreach ($libros as $libro) {

            $pdf->Cell(10, 10, iconv('UTF-8', 'ISO-8859-1', $libro->id), 1, 0, 'C', $fondo);
            $pdf->Cell(60, 10, iconv('UTF-8', 'ISO-8859-1', $libro->titulo), 1, 0, 'C', $fondo);
            $pdf->Cell(40, 10, iconv('UTF-8', 'ISO-8859-1', $libro->autor), 1, 0, 'C', $fondo);
            $pdf->Cell(60, 10, iconv('UTF-8', 'ISO-8859-1', $libro->editorial), 1, 0, 'C', $fondo);
            $pdf->Cell(20, 10, iconv('UTF-8', 'ISO-8859-1', $libro->precio), 1, 1, 'C', $fondo);

            $fondo = !$fondo;
        }




        // Salida del PDF
        $pdf->Output('I', 'listado_libros.pdf', true);
    }
}
