<?php
include "conexion.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM clientes WHERE id_cliente = $id";
    if ($conx->query($sql) === TRUE) {
        header("Location: probando.php"); // Redirige de vuelta a la tabla
        exit();
    } else {
        echo "Error al eliminar el registro: " . $conx->error;
    }
}
?>
