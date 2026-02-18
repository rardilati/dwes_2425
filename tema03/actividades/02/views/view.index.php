<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tabla de Multiplicar</title>

    <!-- css bootstrap 533 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- bootstrapicons 1.11.3 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>
    <!-- Capa principal -->
    <div class="container">
        <!-- cabecera documento -->
        <header class="pb-3 mb-4 border-bottom">
            <!-- icono --> 
            <span class="fs-3"><i class="bi bi-grid-3x3"></i> Actividad 3.2 - Tabla de Multiplicar</span>
        </header>

        <!-- mostrar tabla de multiplicación -->
        <legend>Tabla de Multiplicar del 1 al 10</legend>
        <div class="table-responsive">
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th scope="col"></th>
                        <?php for ($i = 1; $i <= 10; $i++): ?>
                            <th scope="col"><?= $i ?></th>
                        <?php endfor; ?>
                    </tr>
                </thead>

                <?php for ($i = 1; $i <= 10; $i++): ?>
                    <tbody>
                        <tr>
                            <!-- Primera celda de cada fila, que muestra el numero de la fila en negrita -->
                            <th scope="row"><?= $i ?></th>
                            <!-- Bucle interno que recorre las celdas de cada fila -->
                            <?php for ($j = 1; $j <= 10; $j++): ?>
                                <!-- Cada celda contiene el resultado de multiplicar el número de la fila ($i) por el número de la columna ($j) -->
                                <td><?= $i * $j ?></td>
                            <?php endfor; ?>
                        </tr>
                        </tbody>
                    <?php endfor; ?>
            </table>
        </div>

        <!-- Pie del documento -->
        <footer class="footer mt-auto py-3 fixed-bottom bg-light">
            <div class="container">
                <span class="text-muted">
                    ©2024 Raquel Ardila Atienza - DWESE - 2º DAW - Curso 24/25
                </span>
            </div>
        </footer>
    </div>

    <!-- javascript bootstrap 533-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>