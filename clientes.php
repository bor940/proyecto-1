<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

include "include/conexion.php";
include "include/eliminar_clientes.php";
include "include/registrar_clientes.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/646ac4fad6.js" crossorigin="anonymous"></script>
    <title>Clientes</title>
</head>
<body>
    <h1 class="text-center p-3">Clientes</h1>

    <div class="container-fluid row">
        <form class="col-4 p-3" method="POST">
            <h3 class="text-center mb-3">Registro de Clientes</h3>

            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre de la persona</label>
                <input type="text" class="form-control" name="nombre" id="nombre" required>
            </div>
            <div class="mb-3">
                <label for="apellidos" class="form-label">Apellidos de la persona</label>
                <input type="text" class="form-control" name="apellidos" id="apellidos" required>
            </div>
            <div class="mb-3">
                <label for="dni" class="form-label">DNI de la persona</label>
                <input type="text" class="form-control" name="dni" id="dni" required>
            </div>
            <div class="mb-3">
                <label for="fecha" class="form-label">Fecha de Nacimiento</label>
                <input type="date" class="form-control" name="fecha" id="fecha" required>
            </div>
            <div class="mb-3">
                <label for="tel" class="form-label">Teléfono</label>
                <input type="text" class="form-control" name="tel" id="tel" required>
            </div>
            <div class="mb-3">
                <label for="correo" class="form-label">Correo</label>
                <input type="email" class="form-control" name="correo" id="correo" required>
            </div>
            <button type="submit" class="btn btn-primary w-100" name="btnregistrar" value="ok">Registrar</button>
        </form>

        <div class="col-8 p-4">
            <table class="table table-striped">
                <thead class="table-primary">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Apellidos</th>
                        <th scope="col">DNI</th>
                        <th scope="col">FECHA DE NAC</th>
                        <th scope="col">TELÉFONO</th>
                        <th scope="col">CORREO</th>
                        <th scope="col">ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = $conexion->query("SELECT * FROM clientes");
                    while ($datos = $sql->fetch_object()) { ?>
                        <tr>
                            <td><?= htmlspecialchars($datos->id) ?></td>
                            <td><?= htmlspecialchars($datos->nombre) ?></td>
                            <td><?= htmlspecialchars($datos->apellido) ?></td>
                            <td><?= htmlspecialchars($datos->dni) ?></td>
                            <td><?= htmlspecialchars($datos->fecha_nac) ?></td>
                            <td><?= htmlspecialchars($datos->telefono) ?></td>
                            <td><?= htmlspecialchars($datos->correo) ?></td>
                            <td>
                                <a href="modificar_cliente.php?id=<?= urlencode($datos->id) ?>" class="btn btn-sm btn-warning">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <a onclick="return eliminar()" href="clientes.php?id=<?= urlencode($datos->id) ?>" class="btn btn-sm btn-danger">
                                    <i class="fa-solid fa-trash-can"></i>
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <p class="text-center mt-4 mb-0 text-secondary w-100">
            <a href="Menu.php" class="text-decoration-none">Volver</a>
        </p>
    </div>

    <script>
        function eliminar() {
            return confirm("¿Estás seguro de que deseas eliminar este cliente?");
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>