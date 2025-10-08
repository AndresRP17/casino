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
        header("Location: probando.php?msg=editado");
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
</head>
<body>
<div class="container my-4">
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
            <label>Acción</label>
            <input type="text" name="accion" class="form-control" value="<?php echo $fila['accion']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Usuario</label>
            <input type="text" name="usuario" class="form-control" value="<?php echo $fila['usuario']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Plataforma</label>
            <input type="text" name="plataforma" class="form-control" value="<?php echo $fila['plataforma']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Monto</label>
            <input type="number" step="0.01" name="monto" class="form-control" value="<?php echo $fila['monto']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Cliente</label>
            <textarea name="cliente" class="form-control"><?php echo $fila['cliente']; ?></textarea>
        </div>
        <button type="submit" name="actualizar" class="btn btn-primary">Actualizar Registro</button>
    </form>
</div>
</body>
</html>
