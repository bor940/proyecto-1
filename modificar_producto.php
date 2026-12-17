<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

include "include/conexion.php";

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: productos.php");
    exit();
}

$id = intval($_GET["id"]);

include "include/modificar_producto.php";

$sql = $conexion->prepare("SELECT * FROM productos WHERE id = ?");
$sql->bind_param("i", $id);
$sql->execute();
$resultado = $sql->get_result();

if ($resultado->num_rows == 0) {
    header("Location: productos.php");
    exit();
}

$datos = $resultado->fetch_object();
$clientes_res = $conexion->query("SELECT id, nombre, apellido, dni FROM clientes ORDER BY nombre ASC, apellido ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Modificar Producto</title>
</head>
<body>
<form class="col-4 p-3 m-auto" method="POST">
    <h3 class="text-center text-secondary mb-3">Modificar Producto</h3>
    <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

    <div class="mb-3">
        <label class="form-label">Nombre del producto</label>
        <input type="text" class="form-control" name="nombre" value="<?= htmlspecialchars($datos->nombre) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Precio</label>
        <input type="number" step="0.01" class="form-control" name="precio" value="<?= htmlspecialchars($datos->precio) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Cantidad</label>
        <input type="number" class="form-control" name="cantidad" value="<?= htmlspecialchars($datos->cantidad) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <input type="text" class="form-control" name="descripcion" value="<?= htmlspecialchars($datos->descripcion ?? '') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Cliente asignado</label>
        <select class="form-select" name="cliente_id">
            <option value="">-- Sin cliente asignado --</option>
            <?php while ($cli = $clientes_res->fetch_object()): ?>
                <option value="<?= htmlspecialchars($cli->id) ?>"
                    <?= ($datos->cliente_id == $cli->id) ? "selected" : "" ?>>
                    <?= htmlspecialchars($cli->nombre . " " . $cli->apellido . " (" . $cli->dni . ")") ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <button type="submit" class="btn btn-primary w-100" name="btnmodificar" value="ok">Guardar Cambios</button>
    <a href="productos.php" class="btn btn-secondary w-100 mt-2">Cancelar</a>
</form>
</body>
</html>