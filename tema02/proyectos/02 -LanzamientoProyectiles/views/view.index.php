<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>2.2 Cálculo Lanzamiento de Proyectiles</title>

    <!-- css bootstrap 533 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- bootstrap icons 1.11.3 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>
    <!-- capa principal -->
    <div class="container">

        <!-- cabecera documento -->
        <header class="pb-3 mb-4 boorder-bottom">
            <i class="bi bi-calculator"></i> <!-- imagen -->
            <span class="fs-6">Proyecto 2.2 Cálculo Lanzamiento de Proyectiles</span>
        </header>

        <!-- Formulario para ingresar datos -->
        <form action="calcular.php" method="POST">
            <div class="mb-3">
                <label for="vo" class="form-label">Velocidad Inicial :</label>
                <input type="number" step="0.01" class="form-control" id="vi" name="vi" required>
                <p class="text-secondary">Velocidad (m/s)</p>
            </div>
            <div class="mb-3">
                <label for="ao" class="form-label">Ángulo de Lanzamiento:</label>
                <input type="number" step="0.01" class="form-control" id="ao" name="al" required>
                <p class="text-secondary">Angulos en grados</p>
            </div>


            <button type="submit" class="btn btn-primary">Calcular</button>
            <button type="submit" class="btn btn-secondary">Borrar</button>
        </form>

       


            <!-- Pie del documento -->
            <footer class="footer mt-auto py-3 fixed-bottom bg-light">
                <div class="container">
                    <span class="text-muted"> 2024 Raquel Ardila Atienza- DWES - 2º DAW - Curso 24/25</span>
                </div>

            </footer>
        </div>
        <!-- javascript bootstrap 533 -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
            crossorigin="anonymous"></script>
</body>

</html>