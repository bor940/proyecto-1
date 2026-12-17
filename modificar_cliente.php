<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

include "include/conexion.php";

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: clientes.php");
    exit();
}

$id = intval($_GET["id"]);

include "include/modificar_cliente.php";

$sql = $conexion->prepare("SELECT * FROM clientes WHERE id = ?");
$sql->bind_param("i", $id);
$sql->execute();
$resultado = $sql->get_result();

if ($resultado->num_rows == 0) {
    header("Location: clientes.php");
    exit();
}

$datos = $resultado->fetch_object();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Modificar Cliente</title>
</head>
<body>
<form class="col-4 p-3 m-auto" method="POST">
    <h3 class="text-center text-secondary mb-3">Modificar Cliente</h3>
    <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" class="form-control" name="nombre" value="<?= htmlspecialchars($datos->nombre) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Apellidos</label>
        <input type="text" class="form-control" name="apellidos" value="<?= htmlspecialchars($datos->apellido) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">DNI</label>
        <input type="text" class="form-control" name="dni" value="<?= htmlspecialchars($datos->dni) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Fecha de Nacimiento</label>
        <input type="date" class="form-control" name="fecha" value="<?= htmlspecialchars($datos->fecha_nac) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Teléfono</label>
        <input type="text" class="form-control" name="tel" value="<?= htmlspecialchars($datos->telefono) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Correo</label>
        <input type="email" class="form-control" name="correo" value="<?= htmlspecialchars($datos->correo) ?>" required>
    </div>

    <button type="submit" class="btn btn-primary w-100" name="btnmodificar" value="ok">Guardar Cambios</button>
    <a href="clientes.php" class="btn btn-secondary w-100 mt-2">Cancelar</a>
</form>
</body>
</html>