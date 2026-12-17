<?php
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["btnmodificar"])) {
    $id_mod = intval($_POST["id"] ?? 0);
    $nombre = trim($_POST["nombre"] ?? "");
    $apellido = trim($_POST["apellidos"] ?? "");
    $dni = trim($_POST["dni"] ?? "");
    $fecha_nac = trim($_POST["fecha"] ?? "");
    $telefono = trim($_POST["tel"] ?? "");
    $correo = trim($_POST["correo"] ?? "");

    if ($id_mod > 0 && $nombre !== "" && $apellido !== "" && $dni !== "" && $fecha_nac !== "" && $telefono !== "" && $correo !== "") {
        $stmt = $conexion->prepare("UPDATE clientes SET nombre = ?, apellido = ?, dni = ?, fecha_nac = ?, telefono = ?, correo = ? WHERE id = ?");
        $stmt->bind_param("ssssssi", $nombre, $apellido, $dni, $fecha_nac, $telefono, $correo, $id_mod);

        if ($stmt->execute()) {
            header("Location: clientes.php?editado=1");
            exit();
        } else {
            echo '<div class="alert alert-danger py-2">Error al modificar el cliente.</div>';
        }
    } else {
        echo '<div class="alert alert-warning py-2">Completa todos los campos antes de guardar.</div>';
    }
}