<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="stylee.css">
</head>
<body>

<div class="login-container d-flex justify-content-center align-items-center vh-100">
  <div class="login-card p-4 shadow-lg">
    <div class="text-center mb-4">
      <img src="images.jpg" alt="Logo" class="logo-login">
      <h2 class="mt-2">Iniciar Sesión</h2>
    </div>
    
    <form action="login.php" method="POST">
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

</body>
</html>
