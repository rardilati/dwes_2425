<!DOCTYPE html>
<html lang="es">

<head>
    <!-- incluye head -->
    <?php include 'views/layouts/layout.head.html'; ?>
    <title>Gestión de jugadores - Home </title>
</head>

<body>
    <!-- Capa Principal -->
    <div class="container">

        <!-- Encabezado proyecto -->
        <!-- incluye header -->
        <?php include 'views/partials/partial.header.php'; ?>


        <!-- Menú principal -->
        <!-- incluye menú principal -->
        <?php include 'views/partials/partial.menu.php'; ?>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <!-- Mostramos el encabezado de la tabla -->
                    <tr>
                        <th>Id</th>
                        <th>Nombre</th>
                        <th>Equipo</th>
                        <th>Nacionalidad</th>
                        <th>Posiciones</th>
                        <th class='text-end'>Edad</th>
                        <th class='text-end'>Altura</th>
                        <th class='text-end'>Peso</th>
                        <th class='text-end'>Valor</th>

                        <!-- columna de acciones -->
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_jugadores as $indice->$data): ?>
                    <!-- Mostramos cuerpo de la tabla -->
                    <tr class="">
                        <!-- Mostramos detalles del jugador -->
                        <td><?= $jugador->$id ?></td>
                        <td><?= $jugador->$nombre ?></td>
                        <td><?= $equipo[$jugador->getEquipos]  ?></td>
                        <td><?= $jugador->$nacionalidad?></td>
                        <td><?= implode(',', [$jugador->getPosiciones] )?></td>
                        <td><?= $jugador->edad()?></td>
                        <td><?= number_format($jugador->altura ,2,',','.')?></td>
                        <td><?= number_format($jugador->peso, 2,',','.')?>(Kg)</td>
                        <td><?= number_format($jugador->valor,2,',','.')?>(€)</td>
                        <!-- Columna de acciones -->
                        <td>
                            <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                <a href="#" title="Eliminar" class="btn btn-danger"
                                    onclick="return confirm('Confimar elimación del jugador')"><i
                                        class="bi bi-trash-fill"></i></a>
                                <a href="#" title="Editar" class="btn btn-primary"><i
                                        class="bi bi-pencil-square"></i></a>
                                <a href="#" title="Mostrar" class="btn btn-warning"><i class="bi bi-eye-fill"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6">Nº Registros </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    <br><br><br>

    <!-- Pie del documento -->
    <!-- inclye footer -->
    <?php include 'views/partials/partial.footer.php'; ?>

    <!-- Bootstrap Javascript y popper -->
    <!-- incluye javascript -->
    <?php include 'views/layouts/layout.javascript.html'; ?>


</body>

</html>