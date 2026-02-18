<!doctype html>
<html lang="en">

<head>
     <!-- framework bookstrap  -->
     <?php include 'views/layouts/head.html'; ?>

    <title>Actividad 3.3 Tabla Libros</title>

    </head>

<body>
    <!-- capa principal -->
    <div class="container">

        <!-- cabecera documento -->
        <?php include 'views/partials/header.php'; ?>


        <legend>Formulario nuevo Libro</legend>

         <!-- Menú alumnos  -->
         <?php include 'views/partials/m_libros.php'; ?>

        <form action="create.php" method="POST">

            <!--Id-->
            <div class="mb-3 row">
                <label for="inputId" class="col-sm-2 col-form-label">Id</label>
                <div class="col-sm-10">
                    <input type="number" class="form-control" id="inputid" name="id">
                </div>
            </div>
            <!--titulo-->
            <div class="mb-3 row">
                <label for="inputTitulo" class="col-sm-2 col-form-label">Titulo</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputTitulo" name="titulo">
                </div>
            </div>
            <!--autor-->
            <div class="mb-3 row">
                <label for="inputAutor" class="col-sm-2 col-form-label">Autor</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputAutor" name="autor">
                </div>
            </div>
            <!--editorial-->
            <div class="mb-3 row">
                <label for="inputEditorial" class="col-sm-2 col-form-label">editorial</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputEditorial" name="editorial">
                </div>
            </div>
            <!--genero-->
            <div class="mb-3 row">
                <label for="inputGenero" class="col-sm-2 col-form-label">genero</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputGenero" name="genero">
                </div>
            </div>
            <!--precio-->
            <div class="mb-3 row">
                <label for="inputPrecio" class="col-sm-2 col-form-label">precio</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputPrecio" name="precio">
                </div>
            </div>

            <!-- botones de acción -->

            <a class="btn btn-secondary" href="index.php" role="button">Cancelar</a>
            <button type="reset" class="btn btn-danger">Borrar</button>
            <button type="submit" class="btn btn-primary">Enviar</button>

        </form>
        <!-- fin formulario -->

        <!-- Pie del documento -->
        <?php include 'views/partials/footer.php'; ?>




    </div>
    <!-- javascript bootstrap 533 -->
    <?php include 'views/layouts/javascript.html'; ?>

</body>

</html>