<?php
session_start();

// Array de cajas posibles
$cajas = ['1' => 'Facu', '2' => 'Pepito'];

// Guardar nombre de caja en la sesión
$id_caja = $_POST['id_caja'] ?? 1;
$_SESSION['caja'] = $_POST['id_caja'] == 1 ? 'Caja 1 (Facu)' : 'Caja 2 (Pepito)';

// Redirigir al panel principal (probando.php)
header("Location: probando.php");
exit;
?>
