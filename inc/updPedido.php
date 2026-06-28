<?php
require_once __DIR__ . '/../config/conec.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];
} else {
    header("Location: ../datos.php");
    exit;
}

$cliente = $_POST['cliente'];
$pedido = $_POST['pedido'];
$cantidad = $_POST['cantidad'];
$fecha = $_POST['fecha'];

$update = mysqli_query($conn, "UPDATE pedidos SET cliente = '$cliente', 
pedido = '$pedido', cantidad = '$cantidad', fecha = '$fecha' WHERE id = $id");

if ($update == true) {
    header("Location: ../datos.php");
    exit;
} else {
    header("Location: ../datos.php");
    exit;
}
