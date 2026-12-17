<?php
if (!empty($_POST["btneditar"])) {
    if (!empty($_POST["id"]) && !empty($_POST["nombre"]) && !empty($_POST["apellidos"]) && !empty($_POST["dni"]) && !empty($_POST["fecha"]) && !empty($_POST["tel"]) && !empty($_POST["correo"])) {
        
        $id = intval($_POST["id"]); // Captura el ID oculto del formulario
        $nombre = $_POST["nombre"];
        $apellido = $_POST["apellidos"];
        $dni = $_POST["dni"];
        $fecha = $_POST["fecha"];
        $telefono = $_POST["tel"];
        $correo = $_POST["correo"];

        // Asegúrate de que los nombres de las columnas coincidan con tu tabla en MySQL
        $stmt = $conexion->prepare("UPDATE clientes SET nombre = ?, apellidos = ?, dni = ?, fecha_nacimiento = ?, telefono = ?, correo = ? WHERE id = ?");
        $stmt->bind_param("ssssssi", $nombre, $apellido, $dni, $fecha, $telefono, $correo, $id);

        if ($stmt->execute()) {
            echo '<div class="alert alert-success text-center">Cliente actualizado correctamente</div>';
        } else {
            echo '<div class="alert alert-danger text-center">Error al actualizar el cliente</div>';
        }
        $stmt->close();
    } else {
        echo '<div class="alert alert-warning text-center">Completa todos los campos obligatorios</div>';
    }
}
?>
