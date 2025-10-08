<?php
session_start(); // siempre al inicio

// Datos de prueba
$usuario_correcto = "admin";
$contrasena_correcta = "12345";

// Recibimos datos del formulario
$usuario = $_POST['usuario'] ?? '';
$contrasena = $_POST['contrasena'] ?? '';

// Validamos
if($usuario === $usuario_correcto && $contrasena === $contrasena_correcta){
    // Guardamos la sesión
    $_SESSION['usuario'] = $usuario;

    // Redirigimos a probando.php
    header("Location: /casino/probando.php");
    exit();
} else {
    echo "Usuario o contraseña incorrectos.";
}
?>
