<?php
session_start();

// ==============================
// 📌 Seguridad: sesión activa
// ==============================
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login/index.php');
    exit();
}

include "../admin/conexion.php";

$caja = $_SESSION['caja'] ?? 'Facu';

// ==============================
// 📌 Zona horaria
// ==============================
date_default_timezone_set('America/Argentina/Buenos_Aires');
$fecha_hoy   = date('Y-m-d');
$hora_actual = date('H');

// ==============================
// 📌 Turno actual
// ==============================
if ($hora_actual >= 8 && $hora_actual < 16) {
    $turno = 'Mañana';
} elseif ($hora_actual >= 16 && $hora_actual < 24) {
    $turno = 'Tarde';
} else {
    $turno = 'Noche';
}

// ==============================
// 📌 Turno anterior + fecha
// ==============================
if ($turno === 'Mañana') {
    $turnoAnterior = 'Noche';
    $fechaAnterior = date('Y-m-d', strtotime($fecha_hoy . " -1 day"));
} elseif ($turno === 'Tarde') {
    $turnoAnterior = 'Mañana';
    $fechaAnterior = $fecha_hoy;
} else { // Noche
    $turnoAnterior = 'Tarde';
    $fechaAnterior = $fecha_hoy;
}

// ==============================
// 📌 Datos del turno anterior (clientes y fichas)
// ==============================
$prevData = $conx->query("
    SELECT usuarios_finales, fichas_finales
    FROM turnos_activos
    WHERE fecha='$fechaAnterior' AND turno='$turnoAnterior'
    ORDER BY id DESC LIMIT 1
")->fetch_assoc() ?? [
    'usuarios_finales' => 0,
    'fichas_finales'   => 0
];

$prevClientes = $prevData['usuarios_finales'];
$prevFichas   = $prevData['fichas_finales'];

// ==============================
// 📌 Clientes del turno actual
// ==============================
$clientesData = $conx->query("
    SELECT usuarios_iniciales
    FROM turnos_activos
    WHERE fecha='$fecha_hoy' AND turno='$turno'
    ORDER BY id DESC LIMIT 1
")->fetch_assoc();

$inicioClientes = $clientesData['usuarios_iniciales'] ?? $prevClientes;

// Ingresos de clientes en el turno actual
$ingresosTurno = $conx->query("
    SELECT COUNT(*) AS total
    FROM operaciones
    WHERE DATE(fecha)='$fecha_hoy' AND turno='$turno' AND accion='IngresoNormal'
")->fetch_assoc()['total'] ?? 0;

$cierreClientes = $inicioClientes + $ingresosTurno;
$textoInicioClientes = "($ingresosTurno) " . number_format($inicioClientes, 0, ',', '.');

// ==============================
// 📌 Fichas del turno actual
// ==============================
$fichasData = $conx->query("
    SELECT fichas_iniciales
    FROM turnos_activos
    WHERE fecha='$fecha_hoy' AND turno='$turno'
    ORDER BY id DESC LIMIT 1
")->fetch_assoc();

$inicioFichas = $fichasData['fichas_iniciales'] ?? $prevFichas;

// Calcular ingresos y egresos de fichas en tiempo real
$ingresoFichas = $conx->query("
    SELECT SUM(monto) AS total
    FROM operaciones
    WHERE DATE(fecha)='$fecha_hoy' AND turno='$turno' AND accion='IngresoNormal'
")->fetch_assoc()['total'] ?? 0;

$egresoFichas = $conx->query("
    SELECT SUM(monto) AS total
    FROM operaciones
    WHERE DATE(fecha)='$fecha_hoy' AND turno='$turno' AND accion IN('RetiroFichas','Premio')
")->fetch_assoc()['total'] ?? 0;

$cierreFichas = $inicioFichas + $ingresoFichas - $egresoFichas;

// ==============================
// 📌 Movimientos (turno actual + turno anterior)
// ==============================
$condicionTurnos = "
    (DATE(fecha) = '$fechaAnterior' AND turno = '$turnoAnterior')
 OR (DATE(fecha) = '$fecha_hoy' AND turno = '$turno')
";

$resultado = $conx->query("
    SELECT * 
    FROM operaciones 
    WHERE $condicionTurnos
    ORDER BY (DATE(fecha) = '$fecha_hoy' AND turno = '$turno') DESC, fecha DESC, id_operacion DESC
    LIMIT 120
");

// Ingresos del turno
$ingresos = $conx->query("
    SELECT SUM(monto) AS t 
    FROM operaciones 
    WHERE DATE(fecha)='$fecha_hoy' AND turno='$turno'
      AND accion IN('IngresoNormal','Propina')
")->fetch_assoc()['t'] ?? 0;

// Egresos del turno
$egresos = $conx->query("
    SELECT SUM(monto) AS t 
    FROM operaciones 
    WHERE DATE(fecha)='$fecha_hoy' AND turno='$turno'
      AND accion IN('RetiroFichas','Externo','Premio','Bono','Carga Panel')
")->fetch_assoc()['t'] ?? 0;

// Propinas del turno
$propinas = $conx->query("
    SELECT SUM(monto) AS t 
    FROM operaciones 
    WHERE DATE(fecha)='$fecha_hoy' AND turno='$turno' AND accion='Propina'
")->fetch_assoc()['t'] ?? 0;

// Bonos del turno
$bonos = $conx->query("
    SELECT SUM(monto) AS t 
    FROM operaciones 
    WHERE DATE(fecha)='$fecha_hoy' AND turno='$turno' AND accion='Bono'
")->fetch_assoc()['t'] ?? 0;

?>



<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Turno</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="/views/style.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body style="background:#2c2f33; color:#f5f6fa;">

<!-- HEADER -->
<div class="contenedor">
<header class="header d-flex justify-content-between align-items-center p-3 shadow-sm" 
        style="background:#1e2124; color:#f5f6fa; border:none;">
    <div class="logo">
      <a href="probando.php" class="d-flex align-items-center text-decoration-none text-white">
        <img src="facha.jpg" alt="Logo" style="height:50px;" class="me-2">
      </a>
    </div>
    <div class="d-flex gap-2">
      <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
        <a href="contable.php" class="btn btn-outline-success">
          <i class="bi bi-graph-up"></i> Movimientos
        </a>
      <?php endif; ?>
      <a href="../login/logout.php" class="btn btn-outline-danger">
        <i class="bi bi-box-arrow-right"></i> Cerrar sesión
      </a>
    </div>
  </header>
</div>

<div class="container my-4">
  <div class="row g-3">

    <!-- Columna izquierda: Formulario + Info/Resumen -->
    <div class="col-md-3 d-flex flex-column gap-3">
      <!-- FORMULARIO -->
      <div class="card card-form shadow-sm mb-3 bg-dark text-white">
        <div class="card-body">
          <form action="../admin/agregar.php" method="POST">
            <label class="form-label">Acción</label>
            <select class="form-select mb-2" id="accion" name="accion" required>
              <option value="">Seleccione</option>
              <option value="IngresoNormal">Ingreso</option>
              <option value="RetiroFichas">Retiro Fichas</option>
              <option value="Premio">Premio</option>
              <option value="Bono">Bono</option>
              <option value="Propina">Propina</option>
              <option value="CierreFichas">Cierre Fichas</option>
            </select>

            <label class="form-label">Plataforma</label>
            <select class="form-select mb-2" id="plataforma" name="plataforma">
              <option value="">Ninguna</option>
              <option value="Argen">Argen</option>
              <option value="Ganamos">Ganamos</option>
              <option value="BET30">BET30</option>
            </select>

            <label class="form-label">Monto</label>
            <input type="number" class="form-control mb-2" id="monto" name="monto" step="0.01" placeholder="$$$" required>

            <label class="form-label">Nombre del cliente</label>
            <textarea class="form-control mb-2" id="cliente" name="cliente" rows="2" placeholder="Cliente"></textarea>
            <button type="submit" class="btn btn-primary w-100">Guardar</button>
          </form>
        </div>
      </div>
      
<div class="alert alert-info d-flex align-items-center">
  <i class="bi bi-shop me-2"></i>
  <span>Operando en <strong><?= $_SESSION['caja'] ?></strong></span>
</div>


      <!-- INFO + RESUMEN -->
     <div class="col-12 col-md-5">
      <div class="card shadow-sm bg-dark text-white h-100">
        <div class="card-body text-center">
          <h5 class="card-title mb-3">🕒 Info</h5>
          <p class="mb-1">Turno: <span class="text-primary"><?= $turno ?></span></p>
          <p class="mb-1">Responsable: <span class="text-info"><?= $_SESSION['usuario'] ?></span></p>
          <p class="mb-0">Fecha: <span class="text-secondary"><?= $fecha_hoy ?></span></p>
        </div>
      </div>
    </div>

    <!-- Tarjeta Resumen -->
  
    </div>

    <!-- Columna central: Tabla -->
    <div class="col-md-6">
      <div class="card shadow-sm bg-dark text-white">
        <div class="card-body">
          <h5 class="text-center mb-3">Movimientos del turno</h5>
          <div class="table-responsive">
            <table class="table table-striped table-bordered text-center text-white">
              <thead class="table-dark">
                <tr>
                  <th>Hora</th>
                  <th>Acción</th>
                  <th>Plataforma</th>
                  <th>Monto</th>
                  <th>Cliente</th>
              <?php if (isset($_SESSION['rol']) && in_array($_SESSION['rol'], ['admin','empleado'])): ?> 
  <th>Eliminar</th>
<?php endif; ?>
                </tr>
              </thead>
              <tbody>
              <?php while($fila = $resultado->fetch_assoc()): ?>
                <?php
                  $claseMonto = '';
                  $monto = (int)$fila['monto'];

                  if ($fila['accion'] === 'IngresoNormal') {
                      $claseMonto = 'text-success';
                      $montoFormateado = '+' . number_format($monto,0,',','.');
                  } elseif ($fila['accion'] === 'RetiroFichas' || $fila['accion'] === 'Premio') {
                      $claseMonto = 'text-danger';
                      $montoFormateado = '-' . number_format($monto,0,',','.');
                  } elseif ($fila['accion'] === 'IngresoFichas' || $fila['accion'] === 'IngresoClientes') {
                      $claseMonto = 'text-primary';
                      $montoFormateado = '+' . number_format($monto,0,',','.');
                  } else {
                      $montoFormateado = number_format($monto,0,',','.');
                  }
                ?>
                <tr>
                  <td><?= $fila['hora'] ?></td>
                  <td><?= $fila['accion'] ?></td>
                  <td><?= $fila['plataforma'] ?: '-' ?></td>
                  <td class="<?= $claseMonto ?>"><?= $montoFormateado ?></td>
                  <td><?= $fila['cliente'] ?></td>
                  <td>
  <?php if (isset($_SESSION['rol']) && in_array($_SESSION['rol'], ['admin','empleado'])): ?>
  <button class="btn btn-danger btn-sm eliminar-operacion" data-id="<?= $fila['id_operacion'] ?>">
    <i class="bi bi-trash"></i>
  </button>
<?php endif; ?>

</td>
                </tr>
              <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  <!-- Columna derecha: Cards -->
<div class="col-md-3">
  <div class="row g-3">

    <div class="col-12 col-md-6">
      <div class="card p-3 text-center small-card bg-dark text-white">
        <h5>Inicio Clientes</h5>
        <h3 class="text-primary"><?= $textoInicioClientes ?></h3>
      </div>
    </div>

    <div class="col-12 col-md-6">
      <div class="card p-3 text-center small-card bg-dark text-white">
        <h5>Cierre Clientes</h5>
        <h3 class="text-secondary"><?= number_format($cierreClientes,0,',','.') ?></h3>
      </div>
    </div>

 <div class="col-12 col-md-6">
  <div class="card p-3 text-center small-card bg-dark text-white">
    <h5>Inicio Fichas</h5>
    <h3 class="text-primary"><?= number_format($inicioFichas, 0, ',', '.') ?></h3>
  </div>
</div>

<div class="col-12 col-md-6">
  <div class="card p-3 text-center small-card bg-dark text-white">
    <h5>Cierre Fichas</h5>
    <h3 class="text-secondary"><?= number_format($cierreFichas, 0, ',', '.') ?></h3>
  </div>
</div>

    <!-- Nueva card: Propinas -->
    <div class="col-12 col-md-6">
      <div class="card p-3 text-center small-card bg-dark text-white">
        <h5>Propinas</h5>
        <h3 class="text-success">+<?= number_format($propinas,0,',','.') ?></h3>
      </div>
    </div>

    <!-- Nueva card: Bonos -->
    <div class="col-12 col-md-6">
      <div class="card p-3 text-center small-card bg-dark text-white">
        <h5>Bonos</h5>
        <h3 class="text-danger">-<?= number_format($bonos,0,',','.') ?></h3>
      </div>
    </div>

    <!-- Tarjeta Resumen -->
    <div class="col-12 col-md-5">
      <div class="card shadow-sm bg-dark text-white h-300 center">
        <div class="card-body text-center">
          <h5 class="card-title mb-3">📊 Resumen</h5>
          <p class="mb-1">
            Ingresos: <span class="text-success">+$<?= number_format($ingresos,0,',','.') ?></span>
          </p>
          <p class="mb-0">
            Egresos: <span class="text-danger">-$<?= number_format($egresos,0,',','.') ?></span>
          </p>
        </div>
      </div>
    </div>
    </div>

  </div>
</div>

<script>

$(document).on('click', '.eliminar-operacion', function(){
    let id_operacion = $(this).data('id');
    let accion = $(this).closest("tr").find("td:nth-child(2)").text().trim();

    let titulo = "¿Seguro que querés eliminar esta operación?";
    let texto = "Esta acción no se puede deshacer.";
    let icono = "warning";

    // ⚠️ Caso especial: IngresoClientes
    if(accion === "IngresoClientes"){
        titulo = "⚠️ Atención: Vas a borrar un 'IngresoClientes'";
        texto = "Esto va a ELIMINAR el turno completo (todas las operaciones y datos del empleado).";
        icono = "error";
    }
    // Caso especial: IngresoFichas
    else if(accion === "IngresoFichas"){
        titulo = "Eliminar Ingreso de Fichas";
        texto = "Se van a resetear los valores iniciales del turno.";
        icono = "warning";
    }
    // Caso especial: Cierres
    else if(accion === "CierreClientes" || accion === "CierreFichas"){
        titulo = "Eliminar Cierre";
        texto = "El valor de cierre quedará en 0.";
        icono = "info";
    }

    Swal.fire({
        title: titulo,
        text: texto,
        icon: icono,
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, borrar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post('../admin/eliminar.php', {id_operacion:id_operacion}, function(respuesta){
                if(respuesta.trim() === "ok"){
                    Swal.fire({
                        title: "Eliminado",
                        text: "La operación fue eliminada con éxito",
                        icon: "success",
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire("Error", respuesta, "error");
                }
            }).fail(function(xhr){
                Swal.fire("Error AJAX", xhr.status + ": " + xhr.responseText, "error");
            });
        }
    });
});

const accion     = document.getElementById('accion');
const plataforma = document.getElementById('plataforma');
const cliente    = document.getElementById('cliente');
const monto      = document.getElementById('monto');

// viene de PHP
const cierreFichas = <?= $cierreFichas ?>;

accion.addEventListener('change', () => {

    if (accion.value === 'CierreFichas') {

        // monto automático
        monto.value = cierreFichas;
        monto.readOnly = true;

        // bloquear campos que no aplican
        plataforma.value = '';
        plataforma.disabled = true;

        cliente.value = '';
        cliente.disabled = true;

    } else {

        // volver a estado normal
        monto.value = '';
        monto.readOnly = false;

        plataforma.disabled = false;
        cliente.disabled = false;
    }

});


</script>

</body>
</html>



