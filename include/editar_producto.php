<?php
if (!empty($_POST["btneditar"])) {
    if (!empty($_POST["nombre"]) && !empty($_POST["precio"]) && !empty($_POST["cantidad"])) {
        $id = intval($_POST["id"]);
        $nombre = $_POST["nombre"];
        $precio = floatval($_POST["precio"]);
        $cantidad = intval($_POST["cantidad"]);
        $descripcion = $_POST["descripcion"];

        $stmt = $conexion->prepare("UPDATE productos SET nombre = ?, precio = ?, cantidad = ?, descripcion = ? WHERE id = ?");
        $stmt->bind_param("sdisi", $nombre, $precio, $cantidad, $descripcion, $id);

        if ($stmt->execute()) {
            echo '<div class="alert alert-success text-center">Producto actualizado correctamente</div>';
        } else {
            echo '<div class="alert alert-danger text-center">Error al actualizar el producto</div>';
        }
        $stmt->close();
    } else {
        echo '<div class="alert alert-warning text-center">Completa todos los campos obligatorios</div>';
    }
}
?>
