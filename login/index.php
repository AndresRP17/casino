<?php
session_start();

// --- Si viene una petición AJAX, procesamos el login ---
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario_correcto = "admin";
    $contrasena_correcta = "12345";

    $usuario = $_POST['usuario'] ?? '';
    $contrasena = $_POST['contrasena'] ?? '';

    if ($usuario === $usuario_correcto && $contrasena === $contrasena_correcta) {
        $_SESSION['usuario'] = $usuario;
        echo "ok";
    } else {
        echo "error";
    }
    exit(); // Importante para no seguir cargando el HTML de abajo
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="stylee.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="login-container d-flex justify-content-center align-items-center vh-100">
  <div class="login-card p-4 shadow-lg">
    <div class="text-center mb-4">
      <img src="../facha.jpg" alt="Logo" class="logo-login">
      <h2 class="mt-2">Iniciar Sesión</h2>
    </div>
    
    <!-- FORMULARIO -->
    <form id="formLogin">
      <div class="mb-3">
        <label for="usuario" class="form-label">Usuario</label>
        <input type="text" class="form-control" id="usuario" name="usuario" placeholder="Ingresa tu usuario" required>
      </div>
      <div class="mb-3">
        <label for="contrasena" class="form-label">Contraseña</label>
        <input type="password" class="form-control" id="contrasena" name="contrasena" placeholder="Contraseña" required>
      </div>
      <div class="d-grid">
        <button type="submit" class="btn btn-primary btn-login">Entrar</button>
      </div>
    </form>
    
    <p class="text-center mt-3 text-muted">© 2025 Tu Proyecto</p>
  </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Script AJAX -->
<script>
$(document).ready(function() {
  $("#formLogin").submit(function(e) {
    e.preventDefault();

    $.ajax({
      url: "index.php", // se llama a sí mismo
      type: "POST",
      data: $(this).serialize(),
      success: function(respuesta) {
        if (respuesta.trim() === "ok") {
          Swal.fire({
            icon: "success",
            title: "¡Bienvenido!",
            text: "Inicio de sesión exitoso"
          }).then(() => {
            window.location = "/casino/probando.php";
          });
        } else {
          Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "Usuario o contraseña incorrectos"
          });
        }
      },
      error: function() {
        Swal.fire({
          icon: "error",
          title: "Error",
          text: "Hubo un problema al procesar la solicitud."
        });
      }
    });
  });
});
</script>

</body>
</html>
