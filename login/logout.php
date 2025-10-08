<?php
session_start();
session_destroy(); // destruye todas las variables de sesión
header("Location: index.php"); // redirige al login
exit();
?>
