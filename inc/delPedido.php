<?php
require_once __DIR__ . '/../config/conec.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $delete = mysqli_query($conn, "DELETE FROM pedidos WHERE id = $id");
    header("Location: ../datos.php");
    exit;
    
} else {
    header("Location: ../datos.php");
    exit;
}
