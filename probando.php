<?php
session_start();

// Si no hay sesión iniciada, redirigir al login
if(!isset($_SESSION['usuario'])){
    header('Location: login/index.php');
    exit();
}?>

<?php include "conexion.php";
$sql = "SELECT * FROM clientes ORDER BY id_cliente DESC LIMIT 10"; 
$resultado = $conx->query($sql); 

if (!$resultado) {
    die("Error en la consulta SQL: " . $conx->error);
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de ingresos - Casino</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>

<div class="contenedor">
  <header class="header">
    <div class="logo">
      <img src="images.jpg" alt="Logo de la marca">
    </div>

    <div class="btn">
      <a href="login/logout.php" class="btn btn-success">Cerrar sesión</a>
    </div>
  </header>
</div>


<div class="container-fluid my-4">
  <div class="row align-items-start"> <!-- Alinea ambas columnas arriba -->

    <!-- Columna izquierda: Formulario -->
    <div class="col-md-4 mb-3"> <!-- mb-3 para margen inferior en móviles -->
      <h2>Registro</h2>
      <div class="card shadow-sm h-100"> <!-- h-100 para que tenga altura completa -->
        <div class="card-body">
          <form action="agregar.php" method="POST" class="p-3">
            <!-- Acción -->
            <div class="mb-3">
              <label for="accion" class="form-label">Acción</label>
              <input type="text" class="form-control" id="accion" name="accion" placeholder="Ingreso / Retiro / Premio..." required>
            </div>

            <!-- Plataforma -->
            <div class="mb-3">
              <label for="plataforma" class="form-label">Plataforma</label>
              <input type="text" class="form-control" id="plataforma" name="plataforma" placeholder="Máquina / Online / Ruleta..." required>
            </div>

            <!-- Monto -->
            <div class="mb-3">
              <label for="monto" class="form-label">Monto</label>
              <input type="number" class="form-control" id="monto" name="monto" step="0.01" placeholder="$$$" required>
            </div>

            <!-- Clientes -->
            <div class="mb-3">
              <label for="cliente" class="form-label">Clientes</label>
              <textarea class="form-control" id="cliente" name="cliente" rows="3" placeholder="Nombre del cliente"></textarea>
            </div>

            <div class="text-center">
              <button type="submit" class="btn btn-primary px-4">Guardar registro</button>
            </div>

          </form>
        </div>
      </div>
    </div>

    <!-- Columna derecha: Tabla de registros -->
    <div class="col-md-8">
      <h2 class="text-center mb-3">Listado de Registros</h2>
      <div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Hora</th>
              <th>Fecha</th>
              <th>Turno</th>
              <th>Acción</th>
              <th>Usuario</th>
              <th>Plataforma</th>
              <th>Monto</th>
              <th>Clientes</th>
              <th>Editar</th>
              <th>Eliminar</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if ($resultado->num_rows > 0) {
              while ($fila = $resultado->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $fila['id_cliente'] . "</td>";
                echo "<td>" . $fila['hora'] . "</td>";
                echo "<td>" . $fila['fecha'] . "</td>";
                echo "<td>" . $fila['turno'] . "</td>";
                echo "<td>" . $fila['accion'] . "</td>";
                echo "<td>" . $fila['usuario'] . "</td>";
                echo "<td>" . $fila['plataforma'] . "</td>";
                // Definir signo y clase según la acción
              $tipo = strtolower($fila['accion']); // "ingreso", "retiro", "premio", etc.
            if ($tipo === 'ingreso' || $tipo === 'premio') {
                $signo = '+';
                $clase_monto = 'text-success';
            } else {
                $signo = '-';
                $clase_monto = 'text-danger';
            }

echo "<td class='$clase_monto'>" . $signo . "$" . number_format($fila['monto'], 2, ',', '.') . "</td>";

                echo "<td>" . $fila['cliente'] . "</td>";
                echo "<td><a href='editar.php?id=" . $fila['id_cliente'] . "' class='btn btn-primary btn-sm'>Editar</a></td>";
                echo "<td><a href='eliminar.php?id=" . $fila['id_cliente'] . "' class='btn btn-danger btn-sm' onclick=\"return confirm('¿Estás seguro de eliminar este registro?');\">Eliminar</a></td>";
                echo "</tr>";
              }
            } else {
              echo "<tr><td colspan='11' class='text-center'>No hay registros cargados</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>

      <h2 class="mt-4">Movimientos</h2>
      <a href="contable.php" class="btn btn-success">Ver operaciones contables</a>
    </div>
  </div>
</div>




</body>
</html>

