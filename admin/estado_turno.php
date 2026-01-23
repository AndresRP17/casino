<?php
include "conexion.php";

// habilitar errores en desarrollo
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('America/Argentina/Buenos_Aires');
$fecha_hoy = date('Y-m-d');
$hora_actual = date('H');

// turno actual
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

// traer estado guardado o crear uno nuevo
$sql = "SELECT * FROM estado_turno WHERE fecha='$fecha_hoy' AND turno='$turno' LIMIT 1";
$res = $conx->query($sql);

if ($res && $res->num_rows > 0) {
    $estado = $res->fetch_assoc();
} else {
    $estado = [
        "fecha" => $fecha_hoy,
        "turno" => $turno,
        "responsable" => $responsable,
        "usuarios_iniciales" => 0,
        "fichas_iniciales" => 0,
        "usuarios_finales" => 0,
        "fichas_finales" => 0,
        "distribucion_fichas" => json_encode([
            "Argen" => 0,
            "Ganamos" => 0,
            "BET30" => 0
        ])
    ];

    $stmt = $conx->prepare("INSERT INTO estado_turno 
        (fecha, turno, responsable, usuarios_iniciales, fichas_iniciales, usuarios_finales, fichas_finales, distribucion_fichas) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "sssiiiss",
        $estado["fecha"],
        $estado["turno"],
        $estado["responsable"],
        $estado["usuarios_iniciales"],
        $estado["fichas_iniciales"],
        $estado["usuarios_finales"],
        $estado["fichas_finales"],
        $estado["distribucion_fichas"]
    );
    $stmt->execute();
    $stmt->close();
}

// responder en JSON
header("Content-Type: application/json");
echo json_encode($estado);
?>


