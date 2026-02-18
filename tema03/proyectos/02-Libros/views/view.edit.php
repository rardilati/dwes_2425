<!doctype html>
<html lang="es">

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

        <!-- Mostrar la tabla de libros -->
        <legend>Formulario Editar Libros</legend>

        <!-- Menú libros  -->
        <?php include 'views/partials/m_libros.php'; ?>



        <!-- Formulario Nuevo libro -->
        <form action="update.php?id=<?= $id ?>" method="POST">

            <!--Id-->
            <div class="mb-3 row">
                <label for="inputId" class="col-sm-2 col-form-label">Id</label>
                <div class="col-sm-10">
                    <input type="number" class="form-control" id="inputid" name="id" value="<?= $registro['id']?>" readonly >
                </div>
            </div>
            <!--titulo-->
            <div class="mb-3 row">
                <label for="inputTitulo" class="col-sm-2 col-form-label">Titulo</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputTitulo" name="titulo" value="<?= $registro['titulo']?>">
                </div>
            </div>
            <!--autor-->
            <div class="mb-3 row">
                <label for="inputAutor" class="col-sm-2 col-form-label">Autor</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputAutor" name="autor" value="<?= $registro['autor']?>">
                </div>
            </div>
            <!--editorial-->
            <div class="mb-3 row">
                <label for="inputEditorial" class="col-sm-2 col-form-label">editorial</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputEditorial" name="editorial" value="<?= $registro['editorial']?>">
                </div>
            </div>
            <!--genero-->
            <div class="mb-3 row">
                <label for="inputGenero" class="col-sm-2 col-form-label">genero</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputGenero" name="genero" value="<?= $registro['genero']?>">
                </div>
            </div>
            <!--precio-->
            <div class="mb-3 row">
                <label for="inputPrecio" class="col-sm-2 col-form-label">precio</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputPrecio" name="precio" value="<?= $registro['precio']?>">
                </div>
            </div>

            <!-- botones de acción -->
            
            <a class="btn btn-secondary" href="index.php" role="button">Cancelar</a>
            <button type="reset" class="btn btn-danger">Borrar</button>
            <button type="submit" class="btn btn-primary">Actualizar</button>



        </form>
        <!-- fin formulario -->


        <!-- Pie del documento -->
        <?php include 'views/partials/footer.php'; ?>




    </div>
    <!-- javascript bootstrap 533 -->
    <?php include 'views/layouts/javascript.html'; ?>

</body>

</html>