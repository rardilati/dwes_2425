<!DOCTYPE html>
<html lang="es">

<head>
    <?php include 'views/layouts/layout.head.html'; ?>
    <title>Mostrar Profesor - CRUD Profesores </title>
</head>

<body>
    <!-- Capa Principal -->
    <div class="container">

        <!-- Encabezado proyecto -->
        <?php include 'views/partials/partial.header.php'; ?>

        <legend>Formulario Mostrar Profesor</legend>

        <!-- Formulario Nuevo libro -->

        <form>

           <!-- id -->
           <div class="mb-3">
                <label for="id" class="form-label">Id</label>
                <input type="text" class="form-control" name="id" value="<?= $profesor->id?>" disabled>
            </div>

             <!-- nombre -->
             <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" name="nombre" value="<?= $profesor->nombre?>" disabled>
            </div>

            <!-- apellidos -->
            <div class="mb-3">
                <label for="apellidos" class="form-label">Apellidos</label>
                <input type="text" class="form-control" name="apellidos" value="<?= $profesor->apellidos?>" disabled>
            </div>

             <!-- NRP -->
             <div class="mb-3">
                <label for="nrp" class="form-label">Nrp</label>
                <input type="text" class="form-control" name="nrp" value="<?= $profesor->nrp?>" disabled>
            </div>

            <!-- fecha_nacimiento -->
            <div class="mb-3">
                <label for="fecha_nacimiento" class="form-label">Fecha Nacimiento</label>
                <input type="date" class="form-control" name="fecha_nacimiento" value="<?= $profesor->fecha_nacimiento?>" disabled>
            </div>

            <!-- Poblacion -->
            <div class="mb-3">
                <label for="poblacion" class="form-label">Poblacion</label>
                <input type="number" class="form-control" name="poblacion" value="<?= $profesor->poblacion?>" disabled>
            </div>    

            <!-- Especialidad -->
            <div class="mb-3">
                <label for="especialidades" class="form-label">Especialidad</label>
                <input type="text" class="form-control" name="especialidades" value="<?= $especialidades[$profesor->especialidad]?>" disabled>
            </div>

            <!-- Campo Asignaturas -->
            <div class="mb-3">
                <label for="asignaturas" class="form-label">Asignaturas</label>
                <input type="text" class="form-control" name="asignaturas" value="<?= implode(', ', $obj_tabla_profesores->mostrar_nombre_asignaturas($profesor->asignaturas)) ?>" disabled>
            </div>

            <!-- botones de acción -->
            <a class="btn btn-primary" href="index.php" role="button">Cancelar</a>

        </form>

        <!-- Fin formulario nuevo artículo -->



    </div>
    <br><br><br>

    <!-- Pie del documento -->
    <?php include 'views/partials/partial.footer.php'; ?>

    <!-- Bootstrap Javascript y popper -->
    <?php include 'views/layouts/layout.javascript.html'; ?>


</body>

</html>