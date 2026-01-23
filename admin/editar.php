<?php
include "conexion.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM clientes WHERE id_cliente = $id";
    $resultado = $conx->query($sql);

    if ($resultado->num_rows == 1) {
        $fila = $resultado->fetch_assoc();
    } else {
        die("Registro no encontrado");
    }
} else {
    die("ID no especificado");
}

// Procesar la actualización
if (isset($_POST['actualizar'])) {
    $hora = $_POST['hora'];
    $fecha = $_POST['fecha'];
    $turno = $_POST['turno'];
    $accion = $_POST['accion'];
    $usuario = $_POST['usuario'];
    $plataforma = $_POST['plataforma'];
    $monto = $_POST['monto'];
    $cliente = $_POST['cliente'];

    $sql_update = "UPDATE clientes 
                   SET hora='$hora', fecha='$fecha', turno='$turno', accion='$accion', usuario='$usuario', plataforma='$plataforma', monto='$monto', cliente='$cliente'
                   WHERE id_cliente=$id";

    if ($conx->query($sql_update) === TRUE) {
        header("Location: ../views/probando.php?msg=editado");
        exit();
    } else {
        echo "Error al actualizar: " . $conx->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f5f6fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .form-container {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            max-width: 700px;
            margin: 50px auto;
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .form-control:focus {
            border-color: #6c5ce7;
            box-shadow: 0 0 8px rgba(108, 92, 231, 0.3);
        }

        button.btn-primary {
            background-color: #6c5ce7;
            border-color: #6c5ce7;
            transition: 0.3s;
        }

        button.btn-primary:hover {
            background-color: #5b4edc;
            border-color: #5b4edc;
        }

        label {
            font-weight: 600;
            color: #555;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Editar Registro</h2>
    <form action="editar.php?id=<?php echo $id; ?>" method="POST">
        <div class="mb-3">
            <label>Hora</label>
            <input type="time" name="hora" class="form-control" value="<?php echo $fila['hora']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Fecha</label>
            <input type="date" name="fecha" class="form-control" value="<?php echo $fila['fecha']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Turno</label>
            <input type="text" name="turno" class="form-control" value="<?php echo $fila['turno']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Usuario</label>
            <input type="text" name="usuario" class="form-control" value="<?php echo $fila['usuario']; ?>" required>
        </div>
        <!-- Acción -->
<div class="mb-3">
  <label>Acción</label>
  <select name="accion" class="form-select" required>
    <option value="Ingreso" <?php echo ($fila['accion'] == 'Ingreso') ? 'selected' : ''; ?>>Ingreso</option>
    <option value="Retiro" <?php echo ($fila['accion'] == 'Retiro') ? 'selected' : ''; ?>>Retiro</option>
    <option value="Premio" <?php echo ($fila['accion'] == 'Premio') ? 'selected' : ''; ?>>Premio</option>
  </select>
</div>

<!-- Plataforma -->
<div class="mb-3">
  <label>Plataforma</label>
  <select name="plataforma" class="form-select" required>
    <option value="Argen" <?php echo ($fila['plataforma'] == 'Argen') ? 'selected' : ''; ?>>Argen</option>
    <option value="Ganamos" <?php echo ($fila['plataforma'] == 'Ganamos') ? 'selected' : ''; ?>>Ganamos</option>
    <option value="BET30" <?php echo ($fila['plataforma'] == 'BET30') ? 'selected' : ''; ?>>BET30</option>
  </select>
</div>

        <div class="mb-3">
            <label>Monto</label>
            <input type="number" step="0.01" name="monto" class="form-control" value="<?php echo $fila['monto']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Cliente</label>
            <textarea name="cliente" class="form-control" rows="2"><?php echo $fila['cliente']; ?></textarea>
        </div>
        <button type="submit" name="actualizar" class="btn btn-primary w-100">Actualizar Registro</button>
    </form>
</div>

</body>
</html>
