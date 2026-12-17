<?php
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["btnregistrar"])) {
    $nombre = trim($_POST["nombre"] ?? "");
    $apellido = trim($_POST["apellidos"] ?? "");
    $dni = trim($_POST["dni"] ?? "");
    $fecha_nac = trim($_POST["fecha"] ?? "");
    $telefono = trim($_POST["tel"] ?? "");
    $correo = trim($_POST["correo"] ?? "");

    if ($nombre !== "" && $apellido !== "" && $dni !== "" && $fecha_nac !== "" && $telefono !== "" && $correo !== "") {
        $stmt = $conexion->prepare("INSERT INTO clientes (nombre, apellido, dni, fecha_nac, telefono, correo) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $nombre, $apellido, $dni, $fecha_nac, $telefono, $correo);

        if ($stmt->execute()) {
            echo '<div class="alert alert-success py-2">Cliente registrado correctamente.</div>';
        } else {
            echo '<div class="alert alert-danger py-2">Error al registrar el cliente.</div>';
        }
    } else {
        echo '<div class="alert alert-warning py-2">Todos los campos son obligatorios.</div>';
    }
}