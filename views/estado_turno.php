<?php
include "/admin/conexion.php";
session_start();

date_default_timezone_set('America/Argentina/Buenos_Aires');
$fecha_hoy = date('Y-m-d');
$hora_actual = date('H');

// -----------------------------
// Determinar turno actual
// -----------------------------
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

// -----------------------------
// CLIENTES
// -----------------------------
$inicioClientesRow = $conx->query("
    SELECT monto FROM clientes 
    WHERE accion='Ingreso Clientes' 
    AND fecha='$fecha_hoy' AND turno='$turno'
    ORDER BY id_cliente ASC LIMIT 1
")->fetch_assoc();
$clientes_inicio = $inicioClientesRow['monto'] ?? 0;

$cierreClientesRow = $conx->query("
    SELECT monto FROM clientes 
    WHERE accion='Cierre Clientes' 
    AND fecha='$fecha_hoy' AND turno='$turno'
    ORDER BY id_cliente DESC LIMIT 1
")->fetch_assoc();
$clientes_cierre = $cierreClientesRow['monto'] ?? 0;

// -----------------------------
// FICHAS
// -----------------------------
$inicioFichasRow = $conx->query("
    SELECT monto FROM clientes 
    WHERE accion='Ingreso Fichas' 
    AND fecha='$fecha_hoy' AND turno='$turno'
    ORDER BY id_cliente ASC LIMIT 1
")->fetch_assoc();
$fichas_inicio = $inicioFichasRow['monto'] ?? 0;

$cierreFichasRow = $conx->query("
    SELECT monto FROM clientes 
    WHERE accion='Cierre Fichas' 
    AND fecha='$fecha_hoy' AND turno='$turno'
    ORDER BY id_cliente DESC LIMIT 1
")->fetch_assoc();
$fichas_cierre = $cierreFichasRow['monto'] ?? 0;

// Total de retiros de fichas
$retirosFichasRow = $conx->query("
    SELECT SUM(monto) AS total
    FROM clientes
    WHERE fecha='$fecha_hoy' AND turno='$turno'
    AND accion='Retiro Fichas'
")->fetch_assoc();
$fichas_retiros = $retirosFichasRow['total'] ?? 0;

// Saldo de fichas en vivo
$saldo_fichas = ($fichas_cierre > 0) ? $fichas_cierre : ($fichas_inicio - $fichas_retiros);

// -----------------------------
// DISTRIBUCIÓN DE FICHAS POR PLATAFORMA
// -----------------------------
$distribucion = [
    "Argen"   => 0,
    "Ganamos" => 0,
    "BET30"   => 0
];

$resDist = $conx->query("
    SELECT plataforma, SUM(monto) as total
    FROM clientes
    WHERE fecha='$fecha_hoy' AND turno='$turno'
    AND accion IN ('Ingreso','Ingreso Fichas')
    GROUP BY plataforma
");

if ($resDist) {
    while ($row = $resDist->fetch_assoc()) {
        if (isset($distribucion[$row['plataforma']])) {
            $distribucion[$row['plataforma']] = (int)$row['total'];
        }
    }
}

// -----------------------------
// ARMAR RESPUESTA JSON
// -----------------------------
header('Content-Type: application/json');
echo json_encode([
    "turno"            => $turno,
    "responsable"      => $responsable,
    "fecha"            => $fecha_hoy,
    "clientes" => [
        "inicio" => (int)$clientes_inicio,
        "cierre" => (int)$clientes_cierre
    ],
    "fichas" => [
        "inicio"   => (int)$fichas_inicio,
        "retiros"  => (int)$fichas_retiros,
        "cierre"   => (int)$fichas_cierre,
        "saldo"    => (int)$saldo_fichas
    ],
    "distribucion"     => $distribucion
], JSON_PRETTY_PRINT);
?>
