<?php
if (!empty($_POST["btnmodificar"])) {
    $id = intval($_POST["id"]);
    $nombre = trim($_POST["nombre"] ?? "");
    $precio = floatval($_POST["precio"] ?? 0);
    $cantidad = intval($_POST["cantidad"] ?? 0);
    $descripcion = trim($_POST["descripcion"] ?? "");
    $cliente_id = !empty($_POST["cliente_id"]) ? intval($_POST["cliente_id"]) : null;

    if ($nombre !== "") {
        $stmt = $conexion->prepare(
            "UPDATE productos SET nombre = ?, precio = ?, cantidad = ?, descripcion = ?, cliente_id = ? WHERE id = ?"
        );
        $stmt->bind_param("sdisii", $nombre, $precio, $cantidad, $descripcion, $cliente_id, $id);
        $stmt->execute();
        $stmt->close();

        header("Location: productos.php?editado=1");
        exit();
    }
}
?>