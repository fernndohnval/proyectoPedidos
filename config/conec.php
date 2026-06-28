<?php
$conn = mysqli_connect("localhost", "root", "", "rest_pedidos");

if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");
?>