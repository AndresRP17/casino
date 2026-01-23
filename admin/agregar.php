<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include "conexion.php";

date_default_timezone_set('America/Argentina/Buenos_Aires');

// ==============================
// 📌 Fecha y hora actual
// ==============================
$fecha_hoy   = date('Y-m-d');
$hora        = date('H:i:s');
$hora_actual = (int)date('H');

// ==============================
// 📌 Determinar turno
// ==============================
if ($hora_actual >= 8 && $hora_actual < 16) {
    $turno = 'Mañana';
} elseif ($hora_actual >= 16 && $hora_actual < 24) {
    $turno = 'Tarde';
} else {
    $turno = 'Noche';
}

// ==============================
// 📌 Datos del formulario
// ==============================
$accion     = $_POST['accion'] ?? '';
$plataforma = $_POST['plataforma'] ?? '';
$monto      = (float)($_POST['monto'] ?? 0);
$cliente    = $_POST['cliente'] ?? '';

$usuario = $_SESSION['usuario'] ?? 'Sin asignar';
$caja    = $_SESSION['caja'] ?? 'Facu';

// ==============================
// 📌 Guardar operación
// ==============================
$stmt = $conx->prepare("
    INSERT INTO operaciones
    (cliente, accion, plataforma, fecha, hora, turno, usuario, monto, caja)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
");

if (!$stmt) {
    die("ERROR INSERT OPERACION: " . $conx->error);
}

$stmt->bind_param(
    "sssssssds",
    $cliente,
    $accion,
    $plataforma,
    $fecha_hoy,
    $hora,
    $turno,
    $usuario,
    $monto,
    $caja
);
$stmt->execute();

// ==============================
// 📌 Determinar turno anterior
// ==============================
if ($turno === 'Mañana') {
    $turnoAnterior = 'Noche';
    $fechaAnterior = date('Y-m-d', strtotime($fecha_hoy . " -1 day"));
} elseif ($turno === 'Tarde') {
    $turnoAnterior = 'Mañana';
    $fechaAnterior = $fecha_hoy;
} else {
    $turnoAnterior = 'Tarde';
    $fechaAnterior = $fecha_hoy;
}

// ==============================
// 📌 Obtener datos del turno anterior
// ==============================
$resPrev = $conx->query("
    SELECT usuarios_finales, fichas_finales, fichas_argen, fichas_ganamos, fichas_bet30
    FROM turnos_activos
    WHERE fecha='$fechaAnterior' AND turno='$turnoAnterior'
    ORDER BY id DESC
    LIMIT 1
");

if (!$resPrev) {
    die("ERROR TURNO ANTERIOR: " . $conx->error);
}

$prev = $resPrev->fetch_assoc() ?? [
    'usuarios_finales' => 0,
    'fichas_finales'   => 0,
    'fichas_argen'     => 0,
    'fichas_ganamos'   => 0,
    'fichas_bet30'     => 0
];

// ==============================
// 📌 Ver si el turno actual ya existe
// ==============================
$resTurno = $conx->query("
    SELECT id
    FROM turnos_activos
    WHERE fecha='$fecha_hoy' AND turno='$turno'
    ORDER BY id DESC
    LIMIT 1
");

if (!$resTurno) {
    die("ERROR TURNO ACTUAL: " . $conx->error);
}

$turnoActual = $resTurno->fetch_assoc();

if ($turnoActual) {
    // 👉 Usamos el turno existente
    $id_turno = $turnoActual['id'];
} else {
    // 👉 Creamos turno heredando valores
    $stmt_insert = $conx->prepare("
        INSERT INTO turnos_activos
        (fecha, turno, responsable,
         usuarios_iniciales, fichas_iniciales,
         usuarios_finales, fichas_finales,
         fichas_argen, fichas_bet30, fichas_ganamos)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    if (!$stmt_insert) {
        die("ERROR INSERT TURNO: " . $conx->error);
    }

    $stmt_insert->bind_param(
        "sssddddddd",
        $fecha_hoy,
        $turno,
        $usuario,
        $prev['usuarios_finales'],
        $prev['fichas_finales'],
        $prev['usuarios_finales'],
        $prev['fichas_finales'],
        $prev['fichas_argen'],
        $prev['fichas_bet30'],
        $prev['fichas_ganamos']
    );

    $stmt_insert->execute();
    $id_turno = $stmt_insert->insert_id;
}

// ==============================
// 📌 Actualizar turno según acción
// ==============================
switch ($accion) {

    case 'IngresoNormal':
    // fichas
    $stmt = $conx->prepare("
        UPDATE turnos_activos 
        SET fichas_finales = fichas_finales + ?,
            usuarios_finales = usuarios_finales + 1
        WHERE id = ?
    ");
    $stmt->bind_param("di", $monto, $id_turno);
    $stmt->execute();
    break;


    case 'IngresoFichas':
    case 'IngresoNormal':

        $sumUsuarios = ($accion === 'IngresoNormal') ? 1 : 0;

        $stmt = $conx->prepare("
            UPDATE turnos_activos
            SET fichas_finales = fichas_finales + ?,
                usuarios_finales = usuarios_finales + ?
            WHERE id = ?
        ");
        $stmt->bind_param("dii", $monto, $sumUsuarios, $id_turno);
        $stmt->execute();

        if ($plataforma === 'Argen') {
            $sql = "UPDATE turnos_activos SET fichas_argen = fichas_argen + ? WHERE id=?";
        } elseif ($plataforma === 'Ganamos') {
            $sql = "UPDATE turnos_activos SET fichas_ganamos = fichas_ganamos + ? WHERE id=?";
        } elseif ($plataforma === 'BET30') {
            $sql = "UPDATE turnos_activos SET fichas_bet30 = fichas_bet30 + ? WHERE id=?";
        }

        if (!empty($sql)) {
            $stmt = $conx->prepare($sql);
            $stmt->bind_param("di", $monto, $id_turno);
            $stmt->execute();
        }
        break;

    case 'RetiroFichas':
    case 'Premio':

        $stmt = $conx->prepare("
            UPDATE turnos_activos
            SET fichas_finales = fichas_finales - ?
            WHERE id = ?
        ");
        $stmt->bind_param("di", $monto, $id_turno);
        $stmt->execute();

        if ($plataforma === 'Argen') {
            $sql = "UPDATE turnos_activos SET fichas_argen = fichas_argen - ? WHERE id=?";
        } elseif ($plataforma === 'Ganamos') {
            $sql = "UPDATE turnos_activos SET fichas_ganamos = fichas_ganamos - ? WHERE id=?";
        } elseif ($plataforma === 'BET30') {
            $sql = "UPDATE turnos_activos SET fichas_bet30 = fichas_bet30 - ? WHERE id=?";
        }

        if (!empty($sql)) {
            $stmt = $conx->prepare($sql);
            $stmt->bind_param("di", $monto, $id_turno);
            $stmt->execute();
        }
        break;

    case 'CierreFichas':
        // 👉 No se hace nada: el turno ya queda guardado
        break;
}

// ==============================
// 📌 Redirigir
// ==============================
header("Location: ../views/probando.php");
exit;
