<!doctype html>
<html lang="es">

<head>
    <?php require_once 'template/layouts/head.layout.php'; ?>
    <title>Mostrar Album</title>
</head>

<body>
    <!-- Menú fijo superior -->
    <?php require_once 'template/partials/menu.auth.partial.php' ?>

    <!-- Capa Principal -->
    <div class="container">
        <br><br><br><br>

        <!-- capa de mensajes -->
        <?php require_once 'template/partials/mensaje.partial.php' ?>

        <!-- capa errores -->
        <?php require_once 'template/partials/error.partial.php' ?>

        <!-- Estilo card de bootstrap -->
        <div class="card">
            <div class="card-header">
                <!-- Protección ataques XSS -->
                <h5 class="card-title"><?= htmlspecialchars($this->title) ?></h5>
            </div>
            <div class="card-body">
                <!-- Formulario de albumes  -->
                <form>

                    <!-- protección CSRF -->
                    <input type="hidden" name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">



                    <!-- Formulario de albumes sin edicion-->
                    <form>

                        <!-- id -->
                        <div class="mb-3">
                            <label for="id" class="form-label">Id</label>
                            <input type="number" class="form-control" value="<?= $this->album->id ?>" disabled>
                        </div>

                        <!-- Titulo -->
                        <div class="mb-3">
                            <label for="titulo" class="form-label">Titulo</label>
                            <input type="text" class="form-control" value="<?= $this->album->titulo ?>" disabled>
                        </div>
                        <!-- Descripcion -->
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripcion</label>
                            <input type="text" class="form-control" value="<?= $this->album->descripcion ?>" disabled>
                        </div>
                        <!-- Autor -->
                        <div class="mb-3">
                            <label for="autor" class="form-label">Autor</label>
                            <input type="date" class="form-control" value="<?= $this->album->autor ?>" disabled>
                        </div>
                        <!-- Fecha -->
                        <div class="mb-3">
                            <label for="fecha" class="form-label">Fecha</label>
                            <input type="text" class="form-control" value="<?= $this->album->fecha ?>" disabled>
                        </div>

                        <!-- Lugar -->
                        <div class="mb-3">
                            <label for="lugar" class="form-label">Lugar</label>
                            <input type="text" class="form-control" value="<?= $this->album->lugar ?>" disabled>
                        </div>
                        <!-- Categorias -->
                        <div class="mb-3">
                            <label for="categorias" class="form-label">Categoria</label>
                            <input type="text" class="form-control" value="<?= $this->album->categoria ?>" disabled>
                        </div>
                        <!-- Etiquetas -->
                        <div class="mb-3">
                            <label for="etiquetas" class="form-label">Etiquetas</label>
                            <input type="text" class="form-control" value="<?= $this->album->etiquetas ?>" disabled>
                        </div>

                        <!-- Numero fotos -->
                        <div class="mb-3">
                            <label for="num_fotos" class="form-label">Nº Fotos</label>
                            <input type="number" class="form-control" value="<?= $this->album->num_fotos ?>" disabled>
                        </div>

                        <!-- Numero visitas -->
                        <div class="mb-3">
                            <label for="num_visitas" class="form-label">Nº Visitas</label>
                            <input type="number" class="form-control" value="<?= $this->album->num_visitas ?>" disabled>
                        </div>

                        <!-- Carpeta -->
                        <div class="mb-3">
                            <label for="carpeta" class="form-label">Carpeta</label>
                            <input type="text" class="form-control" value="<?= $this->album->carpeta ?>" disabled>
                        </div>
                    </form>

                    <!-- Imágenes -->

                    <?php $imagenes = glob("images/" . $this->album->carpeta . "/*"); ?>
                <?php if (!empty($imagenes)): ?>
                    <div id="carouselExampleDark" class="carousel carousel-dark slide">
                        <div class="carousel-indicators">
                            <?php $contador = 0; ?>
                            <?php foreach ($imagenes as $imagen): ?>
                                <button type="button" data-bs-target="#carouselExampleDark"
                                    data-bs-slide-to="<?= $contador ?>" <?= ($contador == 0) ? 'class="active" aria-current="true"' : null ?> aria-label="Slide <?= $contador ?>"></button>
                                <?php $contador++; ?>
                            <?php endforeach; ?>
                        </div>
                        <div class="carousel-inner">
                            <!-- Recorremos todas las imagenes -->
                            <?php $contador = 0; ?>
                            <?php foreach ($imagenes as $imagen): ?>
                                <!-- Si es la primera, la ponemos activa -->
                                <div class="carousel-item <?= ($contador == 0) ? 'active' : '' ?>" data-bs-interval="5000">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <img src="<?= URL . $imagen ?>" class="d-block"
                                            style="height: 500px; object-fit: cover;" alt="...">
                                    </div>
                                    <div class="carousel-caption d-none d-md-block">
                                        <h5 class="text-white" style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);">
                                            <?= $this->album->titulo ?>
                                        </h5>
                                        <p class="text-white" style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);">
                                            <?= $this->album->fecha ?>
                                        </p>
                                    </div>
                                </div>
                                <?php $contador++; ?>
                            <?php endforeach; ?>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                <?php else: ?>
                    <p>No hay imágenes disponibles para este álbum.</p>
                <?php endif; ?>


                    <!-- botones de acción -->
                    <a class="btn btn-secondary" href="<?= URL ?>album" role="button">Volver</a>
            </div>

            <!-- Fin formulario nuevo artículo -->
        </div>
        <br><br><br>

    </div>

    <!-- /.container -->

    <?php require_once 'template/partials/footer.partial.php' ?>
    <?php require_once 'template/layouts/javascript.layout.php' ?>

</body>

</html>