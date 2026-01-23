<?php
session_start();
include "../admin/conexion.php";

if(!isset($_SESSION['usuario'])){
    header('Location: ../login/index.php');
    exit();
}

date_default_timezone_set('America/Argentina/Buenos_Aires');

// ==============================
// 📌 SALDOS Y RENDIMIENTOS
// ==============================

// Saldo del día.
$fecha_hoy   = date('Y-m-d');

$result_hoy = mysqli_query($conx, "
    SELECT 
        SUM(CASE WHEN accion IN('IngresoNormal') THEN monto ELSE 0 END) AS ingresos_hoy,
        SUM(CASE WHEN accion IN('RetiroFichas','Premio','Egreso','Externo','Bono','Carga Panel') THEN monto ELSE 0 END) AS egresos_hoy
    FROM operaciones
    WHERE fecha = '$fecha_hoy';");

$row_hoy = mysqli_fetch_assoc($result_hoy);
$ingresos_hoy = floatval($row_hoy['ingresos_hoy'] ?? 0);
$egresos_hoy = floatval($row_hoy['egresos_hoy'] ?? 0);
$saldo_hoy = $ingresos_hoy - $egresos_hoy;

// Saldo del mes
$mes_actual = date('m');
$anio_actual = date('Y');
$result_mes = mysqli_query($conx, "
    SELECT 
        SUM(CASE WHEN accion IN('IngresoNormal') THEN monto ELSE 0 END) AS ingresos_mes,
        SUM(CASE WHEN accion IN('RetiroFichas','Premio','Egreso','Externo','Bono','Carga Panel') THEN monto ELSE 0 END) AS egresos_mes
    FROM operaciones
    WHERE MONTH(fecha) = $mes_actual AND YEAR(fecha) = $anio_actual
");
$row_mes = mysqli_fetch_assoc($result_mes);
$ingresos_mes = floatval($row_mes['ingresos_mes'] ?? 0);
$egresos_mes = floatval($row_mes['egresos_mes'] ?? 0);
$saldo_mes = $ingresos_mes - $egresos_mes;

// Balance General
$result_balance = mysqli_query($conx, "
    SELECT 
        SUM(CASE WHEN accion IN('IngresoNormal') THEN monto ELSE 0 END) AS ingresos,
        SUM(CASE WHEN accion IN('RetiroFichas','Premio','Egreso','Externo','Bono','Carga Panel') THEN monto ELSE 0 END) AS egresos
    FROM operaciones
");
$row_balance = mysqli_fetch_assoc($result_balance);
$balance_ingresos = floatval($row_balance['ingresos'] ?? 0);
$balance_egresos  = floatval($row_balance['egresos'] ?? 0);
$balance_saldo    = $balance_ingresos - $balance_egresos;

// Rendimiento últimos 12 meses
$meses = [];
$rendimientos = [];
$meses_array = ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];

for ($i = 11; $i >= 0; $i--) {
    $fecha = strtotime("-$i month");
    $mes_num = date('m', $fecha);
    $anio    = date('Y', $fecha);

    // Nombre del mes
    $meses[] = $meses_array[date('n', $fecha) - 1];

    // Consulta: ingresos reales - egresos reales
    $res = mysqli_query($conx, "
        SELECT 
            SUM(CASE WHEN accion IN('IngresoNormal') THEN monto ELSE 0 END) -
            SUM(CASE WHEN accion IN('RetiroFichas','Premio','Egreso','Externo','Bono','Carga Panel') THEN monto ELSE 0 END) 
            AS total
        FROM operaciones
        WHERE MONTH(fecha) = $mes_num AND YEAR(fecha) = $anio
    ");

    $total_mes = mysqli_fetch_assoc($res)['total'] ?? 0;
    $rendimientos[] = (float)$total_mes;
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Contable</title>
<link rel="stylesheet" href="/views/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>

<body>
    
    
<style>
  /* Fondo general */
  body {
    background-color: #2c2f33 !important; /* gris oscuro */
    color: #f5f6f7 !important;            /* texto claro */
  }

  /* Tarjetas */
  .card {
    background-color: #23272a !important; /* un poco más oscuro que el body */
    color: #f5f6f7 !important;
    border: none !important;
    box-shadow: 0 2px 6px rgba(0,0,0,0.5); /* sombra sutil */
  }

  /* Header o navbar */
  .header, .navbar, .bg-light {
    background-color: #1e2124 !important;
    color: #f5f6f7 !important;
    border: none !important;
    margin-bottom: 20px;
  }

  /* Títulos */
  h3, h5, h6 {
    color: #f5f6f7 !important;
  }

  /* Links */
  a, .nav-link {
    color: #61dafb !important; /* azul clarito para resaltar */
  }
  a:hover, .nav-link:hover {
    color: #1abc9c !important; /* verde agua al pasar el mouse */
  }

  /* Inputs y selects */
  .form-control, .form-select {
    background-color: #2c2f33 !important;
    color: #f5f6f7 !important;
    border: 1px solid #444 !important;
  }
  .form-control:focus, .form-select:focus {
    background-color: #23272a !important;
    border-color: #61dafb !important;
    color: #f5f6f7 !important;
    box-shadow: none !important;
  }

  /* Tablas */
  .table {
    color: #f5f6f7 !important;
    margin-top: 50px !important;
  }
  .table thead {
    background-color: #1e2124 !important;
    color: #f5f6f7 !important;
  }
  .table tbody tr {
    background-color: #2c2f33 !important;
  }
  .table tbody tr:nth-child(even) {
    background-color: #23272a !important;
  }

  /* Botones */
  .btn {
    border: none !important;
  }
  .btn-primary {
    background-color: #5865f2 !important;
  }
  .btn-danger {
    background-color: #e74c3c !important;
  }
  .btn-success {
    background-color: #2ecc71 !important;
  }
  

</style>

 

<div class="contenedor">
<header class="header d-flex justify-content-between align-items-center p-3 bg-light shadow-sm rounded" 
        style="border-radius: 0px !important;">
    <div class="logo">
      <a href="probando.php" class="d-flex align-items-center text-decoration-none">
        <img src="facha.jpg" alt="Logo" style="height:50px;" class="me-2">
      </a>
    </div>
    <div class="d-flex gap-2">
      <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
        <!-- Solo los admins ven este botón -->
        <a href="probando.php" class="btn btn-outline-success">
          <i class="bi bi-graph-up"></i> Volver
        </a>
      <?php endif; ?>
      
      <!-- Todos ven cerrar sesión -->
      <a href="../login/logout.php" class="btn btn-outline-danger">
        <i class="bi bi-box-arrow-right"></i> Cerrar sesión
      </a>
    </div>
  </header>
</div>
</div>


<!-- Gráfico y saldos -->
<div class="d-flex gap-3 mb-4 flex-wrap justify-content-center align-items-start" style="margin-top: 30px; background-color: #2c2f33;">
  <!-- Gráfico -->
  <div class="card p-3" style="min-width:600px; flex:2;">
    <canvas id="rendimientoChart"></canvas>
  </div>

  <!-- Columna derecha -->
  <div style="display:flex; flex-direction:column; gap:20px; flex:1; min-width:250px;">

    <!-- Saldo del día -->
    <div class="card p-3 text-center">
      <h5>Saldo del Día (<?= date('d M Y') ?>)</h5>
      <h3 class="<?= ($saldo_hoy >= 0)?'text-success':'text-danger' ?>">
        <?= ($saldo_hoy >= 0 ? "+$".number_format($saldo_hoy,2,'.',',') : "-$".number_format(abs($saldo_hoy),2,'.',',')) ?>
      </h3>
      <small>
        Ingresos: <span class="text-success">+$<?= number_format($ingresos_hoy,2,'.',',') ?></span> / 
        Egresos: <span class="text-danger">-$<?= number_format($egresos_hoy,2,'.',',') ?></span>
      </small>
    </div>

    <!-- Saldo del mes -->
    <div class="card p-3 text-center">
      <h5>Saldo del Mes (<?= date('M Y') ?>)</h5>
      <h3 class="<?= ($saldo_mes >= 0)?'text-success':'text-danger' ?>">
        <?= ($saldo_mes >= 0 ? "+$".number_format($saldo_mes,2,'.',',') : "-$".number_format(abs($saldo_mes),2,'.',',')) ?>
      </h3>
      <small>
        Ingresos: <span class="text-success">+$<?= number_format($ingresos_mes,2,'.',',') ?></span> / 
        Egresos: <span class="text-danger">-$<?= number_format($egresos_mes,2,'.',',') ?></span>
      </small>
    </div>
<!-- Balance General -->
<div class="card p-3 text-center">
  <h5>Balance General</h5>
  <h3 class="<?= ($balance_saldo >= 0)?'text-success':'text-danger' ?>">
    <?= ($balance_saldo >= 0 ? "+$".number_format($balance_saldo,2,'.',',') : "-$".number_format(abs($balance_saldo),2,'.',',')) ?>
  </h3>
  <small>
    Ingresos: <span class="text-success">+$<?= number_format($balance_ingresos,2,'.',',') ?></span> / 
    Egresos: <span class="text-danger">-$<?= number_format($balance_egresos,2,'.',',') ?></span>
  </small>
</div>

  </div>
</div>

<!-- Filtros -->
<div class="row g-3 mb-3">
    <div class="col-md-2">
        <label>Mes</label>
        <select id="mes" class="form-select">
            <option value="">Todos</option>
            <?php
            $meses_full = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
            for($i=1;$i<=12;$i++):
                echo "<option value='{$i}'>{$meses_full[$i-1]}</option>";
            endfor;
            ?>
        </select>
    </div>
  <div class="col-md-2">
    <label>Año</label>
    <select id="anio" class="form-select">
        <option value="">Todos</option>
        <?php
        $anios = mysqli_query($conx,"SELECT DISTINCT YEAR(fecha) as anio FROM operaciones ORDER BY anio DESC");
        while($a = mysqli_fetch_assoc($anios)):
            echo "<option value='{$a['anio']}'>{$a['anio']}</option>";
        endwhile;
        ?>
    </select>
</div>

<div class="col-md-2">
    <label>Caja</label>
    <select id="caja" class="form-select">
        <option value="">Todos</option>
        <option value="Facu">Facu</option>
        <option value="Pepito">Pepito</option>
    </select>

    </div>
    <div class="col-md-2">
        <label>Usuario</label>
        <select id="usuario" class="form-select">
            <option value="">Todos</option>
            <?php
            $usuarios = mysqli_query($conx,"SELECT DISTINCT usuario FROM operaciones ORDER BY usuario ASC");
            while($u=mysqli_fetch_assoc($usuarios)):
                echo "<option value='{$u['usuario']}'>{$u['usuario']}</option>";
            endwhile;
            ?>
        </select>
    </div>
    <div class="col-md-2">
        <label>Acción</label>
        <select id="accion" class="form-select">
        <option value="">Todas</option>
        <option value="IngresoNormal">Ingreso</option>
        <option value="Premio">Premio</option>
        <option value="IngresoClientes">Clientes Anteriores</option>
        <option value="IngresoFichas">Fichas Anteriores</option>
        <option value="RetiroFichas">Retiro Fichas</option>
        <option value="CierreClientes">Cierre Clientes</option>
        <option value="CierreFichas">Cierre Fichas</option>
        </select>
    </div>
    <div class="col-md-2">
        <label>Cliente</label>
        <select id="cliente" class="form-select">
            <option value="">Todos</option>
            <?php
            $clientes = mysqli_query($conx,"SELECT DISTINCT cliente FROM operaciones ORDER BY cliente ASC");
            while($c=mysqli_fetch_assoc($clientes)):
                echo "<option value='{$c['cliente']}'>{$c['cliente']}</option>";
            endwhile;
            ?>
        </select>
    </div>
    <div class="col-md-2">
        <label>Plataforma</label>
        <select id="plataforma" class="form-select">
            <option value="">Todas</option>
            <option value="Argen">Argen</option>
            <option value="Ganamos">Ganamos</option>
            <option value="BET30">BET30</option>
        </select>
    </div>
</div>

<!-- Tabla AJAX -->
<div id="tabla-movimientos"></div>

<script>
// Función para cargar tabla
function cargarTabla(pagina=1){
    $.get('../admin/tabla_contable_ajax.php', {
        ajax:1,
        mes:$('#mes').val(),
        anio:$('#anio').val(),
        usuario:$('#usuario').val(),
        accion:$('#accion').val(),
        cliente:$('#cliente').val(),
        caja: $('#caja').val(), // 👈 ACÁ
        plataforma:$('#plataforma').val(),
        pagina:pagina
    }, function(data){ $('#tabla-movimientos').html(data); });
}
cargarTabla();
$('#mes,#anio,#usuario,#accion,#cliente, #caja, #plataforma').on('change', function(){ cargarTabla(); });
$(document).on('click', '.pagina-link', function(e){ e.preventDefault(); cargarTabla($(this).data('pagina')); });

// Gráfico
const ctx = document.getElementById('rendimientoChart').getContext('2d');
new Chart(ctx, {
    type:'bar',
    data:{ labels: <?= json_encode($meses) ?>, datasets:[{
        label:'Rendimiento',
        data: <?= json_encode($rendimientos) ?>,
        backgroundColor:'rgba(54,162,235,0.2)',
        borderColor:'rgba(54,162,235,1)',
        borderWidth:2
    }]},
    options:{ responsive:true, plugins:{legend:{display:true,position:'top'}}, scales:{y:{beginAtZero:true}} }
});
</script>

</body>
</html>

