<?php
include "include/conexion.php";

// Validamos que llegue el ID por la URL
if (empty($_GET["id"])) {
    header("Location: productos.php");
    
    exit();
}

$id = intval($_GET["id"]);
$sql = $conexion->query("SELECT * FROM productos WHERE id = $id");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://jsdelivr.net" rel="stylesheet">
    <title>Modificar Producto</title>
</head>
<body>
    <form class="col-4 p-3 m-auto" method="POST">
        <h3 class="text-center text-secondary mb-3">Modificar Producto</h3>
        <input type="hidden" name="id" value="<?= $id ?>">
        
        <?php
        include "include/modificar_producto.php";
        while ($datos = $sql->fetch_object()) { ?>
            <div class="mb-3">
                <label class="form-label">Nombre del producto</label>
                <input type="text" class="form-control" name="nombre" value="<?= $datos->nombre ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Precio</label>
                <input type="number" step="0.01" class="form-control" name="precio" value="<?= $datos->precio ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Cantidad</label>
                <input type="number" class="form-control" name="cantidad" value="<?= $datos->cantidad ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <input type="text" class="form-control" name="descripcion" value="<?= $datos->descripcion ?>">
            </div>
        <?php } ?>

        <button type="submit" class="btn btn-primary w-100" name="btnmodificar" value="ok">Guardar Cambios</button>
        <a href="productos.php" class="btn btn-secondary w-100 mt-2">Cancelar</a>
    </form>
</body>
</html>
