<?php
include 'conexion.php';

// Parámetros de paginación
$por_pagina = 100;
$pagina = isset($_GET['pagina']) ? intval($_GET['pagina']) : 1;
$inicio = ($pagina - 1) * $por_pagina;

// ==============================
// 📌 Filtros
// ==============================
$filtros = [];
if(!empty($_GET['mes']))       $filtros[] = "MONTH(fecha) = ".intval($_GET['mes']);
if(!empty($_GET['anio']))      $filtros[] = "YEAR(fecha) = ".intval($_GET['anio']);
if(!empty($_GET['usuario']))   $filtros[] = "usuario = '".mysqli_real_escape_string($conx,$_GET['usuario'])."'";
if(!empty($_GET['accion']))    $filtros[] = "accion = '".mysqli_real_escape_string($conx,$_GET['accion'])."'";
if(!empty($_GET['cliente']))   $filtros[] = "cliente = '".mysqli_real_escape_string($conx,$_GET['cliente'])."'";
if(!empty($_GET['plataforma']))$filtros[] = "plataforma = '".mysqli_real_escape_string($conx,$_GET['plataforma'])."'";
if(!empty($_GET['caja']))       $filtros[] = "caja = '".mysqli_real_escape_string($conx,$_GET['caja'])."'";


$where = (!empty($filtros)) ? "WHERE ".implode(" AND ", $filtros) : "";

// ==============================
// 📌 Balance General
// ==============================
$sql_balance = "
    SELECT 
        SUM(CASE WHEN accion IN('IngresoNormal') THEN monto ELSE 0 END) AS ingresos,
        SUM(CASE WHEN accion IN('RetiroFichas','Premio','Egreso','Externo','Bono','Carga Panel') THEN monto ELSE 0 END) AS egresos
    FROM operaciones
    $where
";
$balance = mysqli_fetch_assoc(mysqli_query($conx,$sql_balance));
$ingresos = floatval($balance['ingresos'] ?? 0);
$egresos  = floatval($balance['egresos'] ?? 0);
$saldo    = $ingresos - $egresos;

// ==============================
// 📌 Contar total registros
// ==============================
$sql_total = "SELECT COUNT(*) as total FROM operaciones $where";
$total_registros = mysqli_fetch_assoc(mysqli_query($conx,$sql_total))['total'] ?? 0;
$total_paginas = ceil($total_registros / $por_pagina);

// ==============================
// 📌 Obtener movimientos
// ==============================
$sql = "SELECT id_operacion, monto, accion, fecha, hora, cliente, usuario, plataforma, turno, caja
        FROM operaciones
        $where
        ORDER BY fecha DESC, hora DESC LIMIT $inicio,$por_pagina";

$resultado = mysqli_query($conx,$sql);
if(!$resultado){
    die("Error en la consulta SQL: " . mysqli_error($conx) . "<br>Consulta: $sql");
}

// ==============================
// 📌 Tabla
// ==============================
echo '<div class="table-responsive">';
echo '<table class="table table-striped table-hover align-middle mb-0">';
echo '<thead class="table-dark text-center">
<tr>
<th>ID</th><th>Hora</th><th>Fecha</th><th>Turno</th><th>Acción</th>
<th>Usuario</th><th>Plataforma</th><th>Monto</th><th>Cliente</th><th>Caja</th>
</tr></thead><tbody class="text-center">';

// Mapeo para mostrar nombres más amigables
$nombreAccion = [
    'IngresoNormal'   => 'Ingreso',
    'IngresoFichas'   => 'Fichas Anteriores',
    'IngresoClientes' => 'Clientes Anteriores',
    'RetiroFichas'    => 'Retiro de Fichas',
    'Premio'          => 'Premio',
    'CierreClientes'  => 'Cierre Clientes',
    'CierreFichas'    => 'Cierre Fichas'
];

if($resultado->num_rows>0){
    while($fila=$resultado->fetch_assoc()){
        $accion = $fila['accion'];
        $accion_mostrar = $nombreAccion[$accion] ?? $accion;

        // Signo y color según acción
        if ($accion === 'IngresoNormal') {
            $signo = '+';
            $clase_monto = 'text-success fw-bold';
        } elseif ($accion === 'RetiroFichas' || $accion === 'Premio') {
            $signo = '-';
            $clase_monto = 'text-danger fw-bold';
        } else {
            $signo = '';
            $clase_monto = 'text-secondary';
        }

        echo "<tr>
            <td>{$fila['id_operacion']}</td>
            <td>{$fila['hora']}</td>
            <td>{$fila['fecha']}</td>
            <td>{$fila['turno']}</td>
            <td>{$accion_mostrar}</td>
            <td>{$fila['usuario']}</td>
            <td>{$fila['plataforma']}</td>
            <td class='$clase_monto'>$signo$".number_format($fila['monto'],2,',','.')."</td>
            <td>{$fila['cliente']}</td>
            <td>{$fila['caja']}</td>
        </tr>";
    }
} else {
    echo '<tr><td colspan="9" class="text-center text-muted">No hay registros cargados</td></tr>';
}
echo '</tbody></table></div>';

// ==============================
// 📌 Paginación
// ==============================
if($total_paginas>1){
    echo '<nav class="mt-3"><ul class="pagination justify-content-center">';
    for($i=1;$i<=$total_paginas;$i++){
        $active = ($i==$pagina)?'active':'';
        echo "<li class='page-item $active'><a href='#' class='page-link pagina-link' data-pagina='$i'>$i</a></li>";
    }
    echo '</ul></nav>';
}
?>


