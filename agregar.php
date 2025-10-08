<?php
include 'conexion.php'; // Conexión a la base de datos

// Capturamos solo los datos que el usuario debe completar
$accion = $_POST['accion']; // Ej: Ingreso / Retiro / Premio
$plataforma = $_POST['plataforma'];
$monto = $_POST['monto'];
$cliente = $_POST['cliente'];

// 1️⃣ Hora y fecha actuales
date_default_timezone_set('America/Argentina/Buenos_Aires');
$hora = date("H:i:s");
$fecha = date("Y-m-d");

// 2️⃣ Determinar turno y responsable automáticamente
$hora_actual = date('H');

if ($hora_actual >= 8 && $hora_actual < 16) {
    $turno = 'Mañana';
    $usuario = 'María'; // responsable turno mañana
} elseif ($hora_actual >= 16 && $hora_actual < 24) {
    $turno = 'Tarde';
    $usuario = 'Juan'; // responsable turno tarde
} else {
    $turno = 'Noche';
    $usuario = 'Pedro'; // responsable turno noche
}

// 3️⃣ Insertar en clientes
$sql = "INSERT INTO clientes (hora, turno, fecha, accion, usuario, plataforma, monto, cliente)
        VALUES ('$hora', '$turno', '$fecha', '$accion', '$usuario', '$plataforma', '$monto', '$cliente')";

if ($conx->query($sql) === TRUE) {
    $id_cliente = $conx->insert_id;

    // 4️⃣ Determinar tipo contable automáticamente
    $accion_lower = strtolower($accion);
    if ($accion_lower == 'ingreso' || $accion_lower == 'premio') {
        $tipo = 'Ingreso';
    } else {
        $tipo = 'Egreso';
    }

    // 5️⃣ Insertar en operaciones
    $sql_operacion = "INSERT INTO operaciones (id_cliente, accion, monto, fecha_operacion)
                      VALUES ('$id_cliente', '$tipo', '$monto', NOW())";

    if ($conx->query($sql_operacion) === TRUE) {
        header("Location: probando.php?msg=agregado");
        exit();
    } else {
        echo "❌ Error al registrar operación contable: " . $conx->error;
    }

} else {
    echo "❌ Error al guardar cliente: " . $conx->error;
}
?>
