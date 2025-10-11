<?php
session_start();
if(!isset($_SESSION['usuario'])){
    header('Location: login/index.php');
    exit();
}
include 'conexion.php';

// Sumar ingresos y egresos
$total_ingresos = mysqli_fetch_assoc(mysqli_query($conx, "SELECT SUM(monto) AS total FROM operaciones WHERE accion='Ingreso'"))['total'] ?? 0;
$total_egresos = mysqli_fetch_assoc(mysqli_query($conx, "SELECT SUM(monto) AS total FROM operaciones WHERE accion='Egreso'"))['total'] ?? 0;
$saldo = $total_ingresos - $total_egresos;
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Contable</title>
<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
</head>
<body>

  
  <div class="contenedor">
    <header class="header mb-4">
      <div class="logo"><img src="facha.jpg" alt="Logo"></div>
      <div class="btn">
       <div class="btn"><a href="probando.php" class="btn btn-success">Volver</a></div>
      <a href="login/logout.php" class="btn btn-success">Cerrar sesión</a>
    </div>
  </header>
  </div>



  <!-- Dashboard -->
  <div class="resumen-cards d-flex justify-content-center gap-3 flex-wrap mb-4">
    <div class="resumen-card">
      <div class="icono">💰</div>
      <div class="titulo">Ingresos</div>
      <div class="valor ingresos">+$<?php echo number_format($total_ingresos,2); ?></div>
    </div>
    <div class="resumen-card">
      <div class="icono">📉</div>
      <div class="titulo">Egresos</div>
      <div class="valor egresos">-$<?php echo number_format($total_egresos,2); ?></div>
    </div>
    <div class="resumen-card">
      <div class="icono">💎</div>
      <div class="titulo">Saldo Final</div>
      <div class="valor saldo">$<?php echo number_format($saldo,2); ?></div>
    </div>
  </div>

  <!-- Filtros -->
  <div class="row g-3 mb-3">
    <div class="col-md-2">
      <label>Mes</label>
      <select id="mes" class="form-select">
        <option value="">Todos</option>
        <?php setlocale(LC_TIME, 'es_ES.UTF-8', 'Spanish_Spain', 'es_AR.UTF-8');
            for($i=1;$i<=12;$i++): ?>
<option value="<?= $i ?>"><?= ucfirst(strftime('%B', mktime(0,0,0,$i,1))) ?></option>
        <?php endfor; ?>
      </select>
    </div>
    <div class="col-md-2">
      <label>Año</label>
      <select id="anio" class="form-select">
        <option value="">Todos</option>
        <?php 
        $anios = mysqli_query($conx,"SELECT DISTINCT YEAR(fecha) as anio FROM clientes ORDER BY anio DESC");
        while($a = mysqli_fetch_assoc($anios)):
            echo "<option value='{$a['anio']}'>{$a['anio']}</option>";
        endwhile;
        ?>
      </select>
    </div>
    <div class="col-md-2">
      <label>Usuario</label>
      <select id="usuario" class="form-select">
        <option value="">Todos</option>
        <?php
        $usuarios = mysqli_query($conx,"SELECT DISTINCT usuario FROM clientes ORDER BY usuario ASC");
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
        <option value="Ingreso">Ingreso</option>
        <option value="Egreso">Egreso</option>
        <option value="Premio">Premio</option>
      </select>
    </div>
    <div class="col-md-2">
      <label>Cliente</label>
      <select id="cliente" class="form-select">
        <option value="">Todos</option>
        <?php
        $clientes = mysqli_query($conx,"SELECT DISTINCT cliente FROM clientes ORDER BY cliente ASC");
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
        <option value="Maquina">Maquina</option>
        <option value="Online">Online</option>
        <option value="Ruleta">Ruleta</option>
      </select>
  </div>
</div>

  <!-- Tabla + Paginacion -->
  <div id="tabla-movimientos"></div>


<script>
// Función para cargar tabla con filtros y paginación
function cargarTabla(pagina=1){
    var mes = $('#mes').val();
    var anio = $('#anio').val();
    var usuario = $('#usuario').val();
    var accion = $('#accion').val();
    var cliente = $('#cliente').val();
    var plataforma = $('#plataforma').val(); // <-- capturamos el nuevo filtro


    $.get('tabla_contable_ajax.php', {
        ajax:1,
        mes:mes,
        anio:anio,
        usuario:usuario,
        accion:accion,
        cliente:cliente,
        pagina:pagina,
        plataforma:plataforma
    }, function(data){
        $('#tabla-movimientos').html(data);
    });
}

cargarTabla(); // inicializar tabla

// Detectar cambios en filtros
$('#mes, #anio, #usuario, #accion, #cliente, #plataforma').on('change', function(){
    cargarTabla();
});

// Paginación
$(document).on('click', '.pagina-link', function(e){
    e.preventDefault();
    var pagina = $(this).data('pagina');
    cargarTabla(pagina);
});
</script>

</body>
</html>
