<?php
session_start();

// si no está logueado, afuera
if (!isset($_SESSION['usuario'])) {
  header("Location: login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Seleccionar Caja</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <!-- ✨ Estilos custom -->
  <style>
    body {
      background: #0a0a0aff;
    }

    .caja-card {
      border-radius: 18px;
      transition: all 0.3s ease;
      cursor: pointer;
      background: #fff;
    }

    .caja-card:hover {
      transform: translateY(-10px) scale(1.04);
      box-shadow: 0 18px 40px rgba(234, 225, 225, 0.25);
    }

    .caja-card:active {
      transform: scale(0.98);
    }

    .caja-icon {
      transition: transform 0.3s ease;
    }

    .caja-card:hover .caja-icon {
      transform: scale(1.15);
    }

    p{
        color: whitesmoke;
    }

    h2{
        color: white;
    }

  </style>
</head>

<body>

<div class="container vh-100 d-flex flex-column justify-content-center align-items-center">

  <h2 class="mb-2 fw-bold">Seleccionar Caja</h2>
<p class="mb-5 text-light">Elegí la caja con la que vas a operar</p>

  <div class="row w-100 justify-content-center gap-4">

    <!-- CAJA 1 -->
    <div class="col-md-4">
      <form action="guardar_caja.php" method="post">
        <input type="hidden" name="id_caja" value="1">

        <button type="submit" class="card caja-card shadow-sm text-center p-4 w-100 border-0">
          <i class="bi bi-cash-coin display-3 text-success caja-icon"></i>
          <h4 class="mt-3">Caja 1</h4>
          <p class="text-muted mb-0">Operaciones principales</p>
        </button>
      </form>
    </div>

    <!-- CAJA 2 -->
    <div class="col-md-4">
      <form action="guardar_caja.php" method="post">
        <input type="hidden" name="id_caja" value="2">

        <button type="submit" class="card caja-card shadow-sm text-center p-4 w-100 border-0">
          <i class="bi bi-safe display-3 text-primary caja-icon"></i>
          <h4 class="mt-3">Caja 2</h4>
          <p class="text-muted mb-0">Caja secundaria</p>
        </button>
      </form>
    </div>

  </div>
</div>

</body>
</html>

