<?php
require_once __DIR__ . '/../config/conec.php';

$cliente = $_POST['cliente'];
$pedido = $_POST['pedido'];
$cantidad = $_POST['cantidad'];
$fecha = $_POST['fecha'];

$insert = "INSERT INTO pedidos (cliente, pedido, cantidad, fecha)
    VALUES ('$cliente', '$pedido', '$cantidad', '$fecha')";

$resultado = mysqli_query($conn,$insert);

if($resultado == true){
    header("Location: ../datos.php");
    exit;
}

?>