<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Proyecto 2.2 Lanzamiento de Proyectiles</title>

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
            <i class="bi bi-radioactive"></i> <!-- imagen -->
            <span class="fs-6">Proyecto 2.2 Lanzamiento de Proyectiles</span>
            <i class="bi bi-radioactive"></i> <!-- imagen -->
        </header>





        <!-- Tabla  -->

        <div class="container mt-5">
            <h1 class="text-center mb-4">Resultados cálculo Lanzamiento de proyectiles</h1>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th colspan="2" class="text-primary">Valores Iniciales: </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Velocidad Inicial:</strong></td>
                        <td><?php echo $valor1; ?> m/s</td>
                    </tr>
                    <tr>
                        <td><strong>Angulo Inclinancion:</strong></td>
                        <td><?php echo $valor2; ?>°</td>
                    </tr>
                </tbody>
                <thead>
                    <tr>
                        <th colspan="2" class="text-primary">Resultados: </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Ángulo en Radianes:</strong></td>
                        <td><?php echo $anguloRadianes; ?> radianes</td>
                    </tr>
                    <tr>
                        <td><strong>Velocidad inicial X:</strong></td>
                        <td><?php echo $velHorizontal; ?> m/s</td>
                    </tr>
                    <tr>
                        <td><strong>Velocidad inicial Y:</strong></td>
                        <td><?php echo $velVertical; ?> m/s</td>
                    </tr>
                    <tr>
                        <td><strong>Alcance Máximo:</strong></td>
                        <td><?php echo $alcanceMax; ?> m</td>
                    </tr>
                    <tr>
                        <td><strong>Tiempo Total de Vuelo:</strong></td>
                        <td><?php echo $tempVuelo; ?> s</td>
                    </tr>
                    <tr>
                        <td><strong>Altura Máxima:</strong></td>
                        <td><?php echo $alturaMax; ?> m</td>
                    </tr>
                </tbody>
            </table>

            <!-- Botones de accion  -->
            <div class="btn-group" role="group">
                <a class="btn btn-primary" href="index.php" role="button">Volver</a>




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