<?php
if (!empty($_POST["btnregistrar"])) {
    $nombre = trim($_POST["nombre"] ?? "");
    $precio = floatval($_POST["precio"] ?? 0);
    $cantidad = intval($_POST["cantidad"] ?? 0);
    $descripcion = trim($_POST["descripcion"] ?? "");
    $cliente_id = !empty($_POST["cliente_id"]) ? intval($_POST["cliente_id"]) : null;

    if ($nombre !== "") {
        $stmt = $conexion->prepare(
            "INSERT INTO productos (nombre, precio, cantidad, descripcion, cliente_id) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sdisi", $nombre, $precio, $cantidad, $descripcion, $cliente_id);
        $stmt->execute();
        $stmt->close();

        header("Location: productos.php");
        exit();
    }
}
?>