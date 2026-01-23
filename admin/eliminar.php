<?php
include "conexion.php";

if (isset($_POST['id_operacion'])) {
    $id_operacion = (int)$_POST['id_operacion'];

    // 1️⃣ Buscar la operación antes de borrarla
    $op = $conx->query("SELECT * FROM operaciones WHERE id_operacion=$id_operacion")->fetch_assoc();

    if ($op) {
        $fecha   = $op['fecha'];
        $turno   = $op['turno'];
        $accion  = $op['accion'];
        $plataf  = $op['plataforma'];
        $monto   = (float)$op['monto'];

        // ⚠️ Caso especial: si era IngresoClientes -> borrar turno y todas las operaciones del turno
        if ($accion === 'IngresoClientes') {
            $conx->query("DELETE FROM turnos_activos WHERE fecha='$fecha' AND turno='$turno'");
            $conx->query("DELETE FROM operaciones WHERE fecha='$fecha' AND turno='$turno'");
            echo "ok";
            exit;
        }

        // 2️⃣ Borrar SOLO la operación seleccionada
        $conx->query("DELETE FROM operaciones WHERE id_operacion=$id_operacion");

        // 3️⃣ Buscar el turno activo actual
        $turnoData = $conx->query("SELECT * FROM turnos_activos WHERE fecha='$fecha' AND turno='$turno' ORDER BY id DESC LIMIT 1")->fetch_assoc();
        if (!$turnoData) {
            echo "Error: turno no encontrado";
            exit;
        }
        $id_turno = $turnoData['id'];

        // 4️⃣ Revertir según el tipo de operación
        if ($accion === 'IngresoNormal') {
            // Ingreso suma → al borrarlo hay que restar
            $conx->query("UPDATE turnos_activos 
                          SET fichas_finales = fichas_finales - $monto,
                              usuarios_finales = IF(usuarios_finales>0, usuarios_finales-1, 0)
                          WHERE id=$id_turno");

            if ($plataf === 'Argen') {
                $conx->query("UPDATE turnos_activos SET fichas_argen = fichas_argen - $monto WHERE id=$id_turno");
            } elseif ($plataf === 'Ganamos') {
                $conx->query("UPDATE turnos_activos SET fichas_ganamos = fichas_ganamos - $monto WHERE id=$id_turno");
            } elseif ($plataf === 'BET30') {
                $conx->query("UPDATE turnos_activos SET fichas_bet30 = fichas_bet30 - $monto WHERE id=$id_turno");
            }

        } elseif ($accion === 'RetiroFichas' || $accion === 'Premio') {
            // Retiro/Premio resta → al borrarlo hay que sumar
            $conx->query("UPDATE turnos_activos 
                          SET fichas_finales = fichas_finales + $monto
                          WHERE id=$id_turno");

            if ($plataf === 'Argen') {
                $conx->query("UPDATE turnos_activos SET fichas_argen = fichas_argen + $monto WHERE id=$id_turno");
            } elseif ($plataf === 'Ganamos') {
                $conx->query("UPDATE turnos_activos SET fichas_ganamos = fichas_ganamos + $monto WHERE id=$id_turno");
            } elseif ($plataf === 'BET30') {
                $conx->query("UPDATE turnos_activos SET fichas_bet30 = fichas_bet30 + $monto WHERE id=$id_turno");
            }

        } elseif ($accion === 'IngresoFichas') {
            // Si borrás ingreso fichas → dejamos inicio/cierre en 0 para ese turno
            $conx->query("UPDATE turnos_activos 
                          SET fichas_iniciales = 0, fichas_finales = 0,
                              fichas_argen = 0, fichas_ganamos = 0, fichas_bet30 = 0
                          WHERE id=$id_turno");

        } elseif ($accion === 'CierreFichas') {
            // Si borrás cierre fichas → resetear el valor final a 0
            $conx->query("UPDATE turnos_activos SET fichas_finales = 0 WHERE id=$id_turno");

        } elseif ($accion === 'CierreClientes') {
            // Si borrás cierre clientes → resetear a 0
            $conx->query("UPDATE turnos_activos SET usuarios_finales = 0 WHERE id=$id_turno");
        }

        echo "ok";
    } else {
        echo "Error: operación no encontrada";
    }
}
?>






