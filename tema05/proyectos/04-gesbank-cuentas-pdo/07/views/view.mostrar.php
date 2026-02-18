<!DOCTYPE html>
<html lang="es">

<head>
    <?php include 'views/layouts/layout.head.html'; ?>
    <title>Mostrar Libro - CRUD Libros </title>
</head>

<body>
    <!-- Capa Principal -->
    <div class="container">

        <!-- Encabezado proyecto -->
        <?php include 'views/partials/partial.header.php'; ?>

        <legend>Formulario Mostrar Cuenta</legend>

<!-- Formulario Mostrar Cuenta -->

<form>

    <!-- ID -->
    <div class="mb-3">
        <label for="id" class="form-label">ID</label>
        <input type="text" class="form-control" name="id" value="<?= $cuenta->id ?>" disabled>
    </div>

    <!-- Número de Cuenta -->
    <div class="mb-3">
        <label for="num_cuenta" class="form-label">Número de Cuenta</label>
        <input type="text" class="form-control" name="num_cuenta" value="<?= $cuenta->num_cuenta ?>" disabled>
    </div>

    <!-- Cliente ID -->
    <div class="mb-3">
        <label for="cliente_id" class="form-label">Cliente</label>
        <input type="text" class="form-control" name="cliente_id" value="<?= $cuenta->id_cliente ?>" disabled>
    </div>

    <!-- Fecha de Alta -->
    <div class="mb-3">
        <label for="fecha_alta" class="form-label">Fecha Alta</label>
        <input type="date" class="form-control" name="fecha_alta" value="<?= $cuenta->fecha_alta ?>" disabled>
    </div>

    <!-- Fecha Último Movimiento -->
    <div class="mb-3">
        <label for="fecha_ul_mov" class="form-label">Fecha Último Movimiento</label>
        <input type="date" class="form-control" name="fecha_ul_mov" value="<?= $cuenta->fecha_ul_mov ?>" disabled>
    </div>

    <!-- Número de Movimientos -->
    <div class="mb-3">
        <label for="num_movtos" class="form-label">Número de Movimientos</label>
        <input type="number" class="form-control" name="num_movtos" value="<?= $cuenta->num_movtos ?>" disabled>
    </div>

    <!-- Saldo -->
    <div class="mb-3">
        <label for="saldo" class="form-label">Saldo (€)</label>
        <input type="number" class="form-control" name="saldo" step="0.01" value="<?= $cuenta->saldo ?>" disabled>
    </div>

    <!-- Botones de Acción -->
    <a class="btn btn-primary" href="index.php" role="button">Cancelar</a>

</form>

<!-- Fin formulario mostrar cuenta -->
</div>
<br><br><br>

    <!-- Pie del documento -->
    <?php include 'views/partials/partial.footer.php'; ?>

    <!-- Bootstrap Javascript y popper -->
    <?php include 'views/layouts/layout.javascript.html'; ?>


</body>

</html>