<?php
include("config/conec.php");

$fecha = date('d-m-Y');

$select_pedidos = mysqli_query($conn, "SELECT * FROM pedidos");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/datos.css">
</head>

<body>
    <div class="container mt-3">
        <header class="header-page mb-3">
            <h1 class="m-0">Visualización de Pedidos</h1>
            <p class="m-2">Se muestran los pedidos actualizados al: <?php echo $fecha ?></p>
        </header>
        <section class="section-content">
            <div class="section-bar mb-3">
                <a class="btn btn-warning" href="add.php">Añadir Pedido</a>
            </div>
            <div class="content-table p-3">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nº</th>
                            <th>Cliente</th>
                            <th>Pedido</th>
                            <th>Cantidad</th>
                            <th>Precio</th>
                            <th>Fecha</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        //Declarar la variable total antes del while
                        $total = 0.00;
                        while ($pedido = mysqli_fetch_assoc($select_pedidos)) {
                            $precio = $pedido['cantidad'] * 20.00;
                            $total += $precio;
                        ?>
                            <tr>
                                <th><?php echo $i ?></th>
                                <td><?= isset($pedido['cliente']) ? $pedido['cliente'] : '' ?></td>
                                <td><?= isset($pedido['pedido']) ? $pedido['pedido'] : '' ?></td>
                                <td><?= isset($pedido['cantidad']) ? $pedido['cantidad'] : '' ?></td>
                                <td><?php echo "S/ " . $precio ?></td>
                                <td><?= isset($pedido['fecha']) ? date('d-m-y',strtotime($pedido['fecha'])) : '' ?></td>
                                <td>
                                    <form action="edit.php" method="POST" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $pedido['id'] ?>">
                                        <button class="btn btn-outline-success">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                    </form>
                                    <form action="inc/delPedido.php" method="POST" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $pedido['id'] ?>">
                                        <button href="" class="btn btn-outline-danger">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php $i++;
                        } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3"></td>
                            <th> Total</th>
                            <td><?php echo "S/ " . $total ?></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>