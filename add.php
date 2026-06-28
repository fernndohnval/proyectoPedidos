<?php
require_once 'config/conec.php';

$fecha = date('d-m-Y');

$select_pedidos = mysqli_query($conn, "SELECT * FROM pedidos");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Añadir Pedidos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/add.css">
</head>

<body>
    <div class="container main mt-3 pb-3">
        <header class="header-page pt-4 mb-2">
            <h1 class="m-0">Añadir Pedidos</h1>
            <p class="m-2">Se muestran los pedidos actualizados al: <?php echo $fecha ?></p>
        </header>
        <section class="section-content">
            <form action="./inc/insPedido.php" method="POST" class="form p-3">
                <div class="row">
                    <div class="col-sm">
                        <label for="">Cliente</label>
                        <input type="text" class="form-control" name="cliente">
                    </div>
                    <div class="col-sm">
                        <label for="">Pedido</label>
                        <input type="text" class="form-control" name="pedido">
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm">
                        <label for="">Cantidad</label>
                        <input type="number" class="form-control" name="cantidad">
                    </div>
                    <div class="col-sm">
                        <label for="">Fecha</label>
                        <input type="date" class="form-control" name="fecha">
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-12">
                        <button class="btn btn-outline-success w-100">Guardar</button>
                    </div>
                </div>
            </form>
        </section>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>