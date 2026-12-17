<?php
if (isset($_GET["id"]) && is_numeric($_GET["id"])) {
    $id_eliminar = intval($_GET["id"]);

    $stmt = $conexion->prepare("DELETE FROM productos WHERE id = ?");
    $stmt->bind_param("i", $id_eliminar);

    if ($stmt->execute()) {
        header("Location: productos.php?eliminado=1");
        exit();
    } else {
        echo '<div class="alert alert-danger py-2">Error al eliminar el producto.</div>';
    }
}