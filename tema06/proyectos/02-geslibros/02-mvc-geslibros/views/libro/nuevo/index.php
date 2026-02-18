<!doctype html>
<html lang="es">

<head>
    <?php require_once 'template/layouts/head.layout.php'; ?>
    <title><?= $this->title ?> </title>
</head>

<body>
    <!-- Menú fijo superior -->
    <?php require_once 'template/partials/menu.partial.php' ?>

    <!-- Capa Principal -->
    <div class="container">
        <br><br><br><br>

        <!-- capa de mensajes -->
        <?php require_once 'template/partials/mensaje.partial.php' ?>

        <!-- Estilo card de bootstrap -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title"><?= $this->title ?></h5>
            </div>
            <div class="card-body">
                <!-- Formulario de Libros -->
                <form action="<?= URL ?>libro/create" method="POST">

                    <!-- Título -->
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título</label>
                        <input type="text" class="form-control" name="titulo">
                    </div>

                    <!-- Select Dinámico Autores -->
                    <div class="mb-3">
                        <label for="autor_id" class="form-label">Autor</label>
                        <select class="form-select" name="autor_id">
                            <option selected disabled>Seleccione autor</option>
                            <!-- Mostrar lista de autores -->
                            <?php foreach ($this->autores as $indice => $data): ?>
                                <option value="<?= $indice ?>">
                                    <?= $data ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Select Dinámico Editoriales -->
                    <div class="mb-3">
                        <label for="editorial_id" class="form-label">Editorial</label>
                        <select class="form-select" name="editorial_id">
                            <option selected disabled>Seleccione editorial</option>
                            <!-- Mostrar lista de editoriales -->
                            <?php foreach ($this->editoriales as $indice => $data): ?>
                                <option value="<?= $indice ?>">
                                    <?= $data ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Precio -->
                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio (€)</label>
                        <input type="text" class="form-control" name="precio">
                    </div>

                    <!-- Stock -->
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock</label>
                        <input type="text" class="form-control" name="stock">
                    </div>

                    <!-- Fecha Edición -->
                    <div class="mb-3">
                        <label for="fecha_edicion" class="form-label">Fecha de Edición</label>
                        <input type="date" class="form-control" name="fecha_edicion">
                    </div>

                    <!-- ISBN -->
                    <div class="mb-3">
                        <label for="isbn" class="form-label">ISBN</label>
                        <input type="text" class="form-control" name="isbn">
                    </div>

                    <!-- Lista Checkbox Dinámica Géneros -->
                    <div class="mb-3">
                        <label for="generos_id" class="form-label">Seleccione Géneros</label>
                        <div>
                            <!-- Mostrar lista de géneros -->
                            <?php foreach ($this->generos as $indice => $data): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                        name="generos_id[]"
                                        value="<?= $indice ?>"
                                        
                                    >
                                    <label class="form-check-label" for="genero_<?= $indice ?>">
                                        <?= $data ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="card-footer">
                        <!-- botones de acción -->
                        <a class="btn btn-secondary" href="<?= URL ?>libro" role="button">Cancelar</a>
                        <button type="reset" class="btn btn-danger">Borrar</button>
                        <button type="submit" class="btn btn-primary">Enviar</button>
                    </div>
                </form>
                <!-- Fin formulario nuevo libro -->
            </div>
            <br><br><br>

        </div>

        <!-- /.container -->

        <?php require_once 'template/partials/footer.partial.php' ?>
        <?php require_once 'template/layouts/javascript.layout.php' ?>

</body>

</html>