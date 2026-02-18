<!doctype html>
<html lang="es">

<head>
    <!-- Frameworks bootstrap -->
    <?php include 'views/layouts/head.html'; ?>

    <title>Proyecto 31 - CRUD Alumnos Array</title>
</head>

<body>
    <!-- capa principal -->
    <div class="container">

        <!-- cabecera documento -->
        <?php include 'views/partials/header.php' ?>

        <!-- Mostrar la tabla de alumnos -->
        <legend>Información del Alumno</legend>

        <!-- Formulario Mostrar Alumno -->
        <form>

            <!-- ID del alumno -->
            <div class="mb-3 row">
                <label for="inputId" class="col-sm-2 col-form-label">ID:</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputId" name="id" value="<?= $alumno->getId(); ?>" disabled>
                </div>
            </div>

            <!-- Nombre del alumno -->
            <div class="mb-3 row">
                <label for="inputNombre" class="col-sm-2 col-form-label">Nombre:</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputNombre" name="nombre" value="<?= $alumno->getNombre(); ?>" disabled>
                </div>
            </div>

            <!-- Apellidos del alumno -->
            <div class="mb-3 row">
                <label for="inputApellidos" class="col-sm-2 col-form-label">Apellidos:</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputApellidos" name="apellidos" value="<?= $alumno->getApellidos(); ?>" disabled>
                </div>
            </div>

            <!-- Email del alumno -->
            <div class="mb-3 row">
                <label for="inputEmail" class="col-sm-2 col-form-label">Email:</label>
                <div class="col-sm-10">
                    <input type="email" class="form-control" id="inputEmail" name="email" value="<?= $alumno->getEmail(); ?>" disabled>
                </div>
            </div>

            <!-- Fecha de Nacimiento -->
            <div class="mb-3 row">
                <label for="inputFechaNacimiento" class="col-sm-2 col-form-label">Fecha de Nacimiento:</label>
                <div class="col-sm-10">
                    <input type="date" class="form-control" id="inputFechaNacimiento" name="fecha_nacimiento" value="<?= $alumno->getFechaNacimiento(); ?>" disabled>
                </div>
            </div>

            <!-- Edad del alumno -->
            <div class="mb-3 row">
                <label for="inputEdad" class="col-sm-2 col-form-label">Edad:</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputEdad" value="<?= $alumno->getEdad(); ?>" disabled>
                </div>
            </div>

            <!-- Curso -->
            <div class="mb-3 row">
                <label for="inputCurso" class="col-sm-2 col-form-label">Curso:</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputCurso" name="curso" value="<?= $cursos[$alumno->getCurso()]; ?>" disabled>
                </div>
            </div>

            <!-- Asignaturas -->
            <div class="mb-3 row">
                <label for="inputAsignaturas" class="col-sm-2 col-form-label">Asignaturas:</label>
                <div class="col-sm-10">
                    <textarea class="form-control" id="inputAsignaturas" rows="3" disabled><?= implode(', ', $alumno->getAsignaturas()); ?></textarea>
                </div>
            </div>

            <!-- Botón de retorno -->
            <a class="btn btn-secondary" href="index.php" role="button">Volver</a>

        </form>
        <!-- fin formulario -->


        <!-- Pie del documento -->
        <?php include 'views/partials/footer.php'; ?>

    </div>
    <!-- javascript bootstrap 533 -->
    <?php include 'views/layouts/javascript.html'; ?>
</body>

</html>