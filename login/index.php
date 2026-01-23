<?php
session_start();
require "../admin/conexion.php";

date_default_timezone_set('America/Argentina/Buenos_Aires');
$hora_actual = date('H');

// Determinar turno actual
if ($hora_actual >= 8 && $hora_actual < 16) {
    $turno = 'Mañana';
    $responsable = 'Facu';
} elseif ($hora_actual >= 16 && $hora_actual < 24) {
    $turno = 'Tarde';
    $responsable = 'Valentina';
} else {
    $turno = 'Noche';
    $responsable = 'Celeste';
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = $_POST['usuario'] ?? '';
    $contrasena = $_POST['contrasena'] ?? '';

    $sql = "SELECT * FROM usuarios WHERE usuario=? AND password=?";
    $stmt = $conx->prepare($sql);
    $stmt->bind_param("ss", $usuario, $contrasena);
    $stmt->execute();
    $resultado = $stmt->get_result();


    if ($resultado->num_rows === 1) {
        $row = $resultado->fetch_assoc();

        $_SESSION['usuario'] = $row['usuario'];
        $_SESSION['rol'] = $row['rol'];

        if ($row['rol'] === "admin") {
            // Admin entra siempre
            echo "ok_admin";
        } else {
            // Empleado: solo en su turno o si es francos
            if ($row['usuario'] === $responsable || $row['usuario'] === "francos") {
                echo "ok_empleado";
            } else {
                echo "error_turno";
            }
        }
    } else {
        echo "error"; // usuario/pass inválidos
    }
    exit();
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
  <!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&display=swap" rel="stylesheet">

<style>
  h2 {
    font-family: 'Poppins', sans-serif;
    font-weight: 600;
    color: #6c2bd9;
    text-align: center;
    margin-bottom: 1rem;
  }
</style>

</head>
<body>

<div class="login-container d-flex justify-content-center align-items-center vh-100">
  <div class="login-card p-4 shadow-lg">
    <div class="text-center mb-4">
      <img src="facha.jpg" alt="Logo" class="logo-login">
      <h2 class="mt-2">Iniciar Sesión</h2>
    </div>
    
    <!-- FORMULARIO -->
<style>


  /* ===== Inputs flotantes ===== */
  .input-group {
    position: relative;
    margin-bottom: 1.5rem;
  }

  .input-group input {
    width: 100%;
    padding: 12px 10px;
    border: 2px solid #6c2bd9; /* violeta */
    border-radius: 6px;
    font-size: 16px;
    outline: none;
    background: transparent;
  }

  .input-group label {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c2bd9;
    font-size: 16px;
    pointer-events: none;
    transition: 0.3s ease;
    background: white;
    padding: 0 4px;
  }

  .input-group input:focus + label,
  .input-group input:not(:placeholder-shown) + label {
    top: -8px;
    font-size: 13px;
    color: #6c2bd9;
  }

  /* ===== Botón lindo ===== */
  .btn-lindo {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    color: white;
    background: linear-gradient(135deg, #6c2bd9, #8b5cf6);
    cursor: pointer;
    transition: 0.3s ease;
    box-shadow: 0 4px 12px rgba(108, 43, 217, 0.3);
  }

  .btn-lindo:hover {
    background: linear-gradient(135deg, #8b5cf6, #a78bfa);
    box-shadow: 0 6px 16px rgba(108, 43, 217, 0.5);
    transform: translateY(-2px);
  }

  .btn-lindo:active {
    transform: translateY(1px);
    box-shadow: 0 3px 8px rgba(108, 43, 217, 0.3);
  }
</style>

<!-- FORMULARIO -->
<form id="formLogin" method="post">
  <div class="input-group">
    <input type="text" id="usuario" name="usuario" placeholder=" " required>
    <label for="usuario">Usuario</label>
  </div>

  <div class="input-group">
    <input type="password" id="contrasena" name="contrasena" placeholder=" " required>
    <label for="contrasena">Contraseña</label>
  </div>

  <button type="submit" class="btn-lindo">Entrar</button>
</form>

<!-- Footer -->
<p class="text-center mt-3 text-muted">© 2025 Mi Proyecto</p>
<p class="text-center" style="font-size: 0.75rem; color: #aaa;">
  By Andrés Fernández
</p>



<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
  $("#formLogin").submit(function(e) {
    e.preventDefault();

    $.ajax({
      url: "index.php", // procesa login
      type: "POST",
      data: $(this).serialize(),
      success: function(respuesta) {
        respuesta = respuesta.trim();

        if (respuesta === "ok_admin") {
          Swal.fire({
            icon: "success",
            title: "¡Bienvenida/o Admin!",
            text: "Inicio de sesión exitoso"
          }).then(() => {
            // 👉 admin de momento va a probando.php
            window.location = "/casino//views/caja.php";
          });
        } else if (respuesta === "ok_empleado") {
          Swal.fire({
            icon: "success",
            title: "¡Bienvenida/o!",
            text: "Inicio de sesión exitoso"
          }).then(() => {
            window.location = "/casino/views/caja.php";
          });
        } else if (respuesta === "error_turno") {
          Swal.fire({
            icon: "warning",
            title: "⏳ No es tu turno",
            text: "Solo podés ingresar en tu horario asignado."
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
