<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú Principal - Tienda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5 text-center">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2>Bienvenido, <?= htmlspecialchars($_SESSION["usuario"]) ?> 👋</h2>
        <a href="logout.php" class="btn btn-outline-danger">Cerrar Sesión</a>
    </div>

    <h1 class="mb-4 text-primary fw-bold">Panel de Administración de la Tienda</h1>
    <p class="text-muted mb-5">Selecciona el módulo del sistema al que deseas acceder:</p>

    <div class="row justify-content-center g-4">
        <div class="col-md-4">
            <div class="card shadow-sm h-100 p-3">
                <div class="card-body d-flex flex-column justify-content-between">
                    <h5 class="card-title text-secondary">Gestión de Clientes</h5>
                    <p class="card-text small text-muted">Alta, baja, edición y listado de compradores de la tienda.</p>
                    <a href="clientes.php" class="btn btn-primary btn-lg w-100 mt-3">Ir a Clientes</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100 p-3">
                <div class="card-body d-flex flex-column justify-content-between">
                    <h5 class="card-title text-secondary">Inventario de Productos</h5>
                    <p class="card-text small text-muted">Administración de stock, precios y descripción de artículos.</p>
                    <a href="productos.php" class="btn btn-warning btn-lg w-100 mt-3 text-white">Ir a Productos</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>