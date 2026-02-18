<!doctype html>
<html lang="en">

<head>
    <!-- framework bookstrap  -->
    <?php include 'views/layouts/head.html'; ?>
    
    <title>Actividad 3.3 - Tabla de Libros</title>

    </head>

<body>
    <!-- capa principal -->
    <div class="container">

       <!-- cabecera documento -->
       <?php include 'views/partials/header.php'; ?>

        <!-- Mostrar la tabla de Libros  -->
        <legend>Tabla Libros</legend>

       <!-- Menú alumnos  -->
       <?php include 'views/partials/m_libros.php'; ?>

       <div class="table-responsive">
            <table class="table table-striped table-hover border">
                <thead>
                    <tr>
                        <th scope="col">Id</th>
                        <th scope="col">Titulo</th>
                        <th scope="col">Autor</th>
                        <th scope="col">Editorial</th>
                        <th scope="col">Genero</th>
                        <th scope="col">Precio</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($libros as $registro): ?>
                        <tr class="">
                            <td><?= $registro['id'] ?></td>
                            <td><?= $registro['titulo'] ?></td>
                            <td><?= $registro['autor'] ?></td>
                            <td><?= $registro['editorial'] ?></td>
                            <td><?= $registro['genero'] ?></td>
                            <td><?= number_format($registro['precio'], 2,',','.') ?> €</td>

                          

                             <!-- Botones de Accion  -->

                             <td>
                                <!-- Boton Eliminar  -->
                                <a href="delete.php?id=<?= $registro['id'] ?>" title="Eliminar"
                                    onclick="return confirm('Confirmar eliminación del libro')">
                                    <i class="bi bi-trash-fill"></i></a>


                                <!-- Boton editar  -->

                                <a href="edit.php?id=<?= $registro['id'] ?>" title="Editar">
                                    <i class="bi bi-pencil-square"></i></a>

                                <!-- botón  mostrar -->
                                <a href="show.php?id=<?= $registro['id'] ?>" title="Mostrar">
                                <i class="bi bi-card-text"></i></a> 
                                    
                            </td>


                        </tr>
                    <?php endforeach; ?>
                </tbody>
             <tfoot>
                <tr>
                    <td colspan="7">Total Libros: <?= count($libros) ?></td>
                </tr>
                </tfoot>
            </table>
        </div>


        <!-- Pie del documento -->
        <?php include 'views/partials/footer.php'; ?>

    </div>
    
    <!-- javascript bootstrap 533 -->
    <?php include 'views/layouts/javascript.html'; ?>

</body>

</html>