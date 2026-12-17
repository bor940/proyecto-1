<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

include "include/conexion.php";
include "include/eliminar_productos.php";
include "include/registrar_productos.php";

// 1. Obtener lista de clientes para el desplegable y filtro
$clientes_lista = [];
$res_clientes = $conexion->query("SELECT id, nombre, apellido, dni FROM clientes ORDER BY nombre ASC, apellido ASC");
while ($cli = $res_clientes->fetch_object()) {
    $clientes_lista[] = $cli;
}

// 2. Recoger parámetros de búsqueda y filtro
$busqueda = trim($_GET["q"] ?? "");
$estado_stock = $_GET["stock"] ?? "todos";
$cliente_filtro = $_GET["cliente_id"] ?? "";
$vista = $_GET["vista"] ?? "todo";

// 3. Consulta con LEFT JOIN para traer los datos del cliente asociado
$sql_texto = "SELECT p.*, c.nombre AS cliente_nombre, c.apellido AS cliente_apellido, c.dni AS cliente_dni
              FROM productos p
              LEFT JOIN clientes c ON p.cliente_id = c.id
              WHERE 1=1";
$tipos = "";
$parametros = [];

if ($busqueda !== "") {
    $sql_texto .= " AND (p.nombre LIKE ? OR p.descripcion LIKE ? OR c.nombre LIKE ? OR c.apellido LIKE ?)";
    $like = "%" . $busqueda . "%";
    $tipos .= "ssss";
    $parametros[] = $like;
    $parametros[] = $like;
    $parametros[] = $like;
    $parametros[] = $like;
}

if ($cliente_filtro !== "" && is_numeric($cliente_filtro)) {
    $sql_texto .= " AND p.cliente_id = ?";
    $tipos .= "i";
    $parametros[] = intval($cliente_filtro);
}

if ($estado_stock === "bajo") {
    $sql_texto .= " AND p.cantidad > 0 AND p.cantidad <= 5";
} elseif ($estado_stock === "agotado") {
    $sql_texto .= " AND p.cantidad <= 0";
} elseif ($estado_stock === "disponible") {
    $sql_texto .= " AND p.cantidad > 0";
}

$sql_texto .= " ORDER BY p.id DESC";

$stmt = $conexion->prepare($sql_texto);
if (!empty($parametros)) {
    $stmt->bind_param($tipos, ...$parametros);
}
$stmt->execute();
$resultado_productos = $stmt->get_result();

$productos = [];
while ($fila = $resultado_productos->fetch_object()) {
    $productos[] = $fila;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/646ac4fad6.js" crossorigin="anonymous"></script>
    <title>Productos - Catálogo y Gestión</title>
    <style>
        .card-producto {
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .card-producto:hover {
            transform: translateY(-3px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.08) !important;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid py-4 px-4">
        <!-- Encabezado y navegación -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h1 class="fw-bold mb-0">Productos</h1>
                <small class="text-muted">Catálogo, búsqueda y administración de inventario</small>
            </div>
            <div class="d-flex gap-2">
                <a href="Menu.php" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-arrow-left me-1"></i> Volver al Menú
                </a>
                <a href="logout.php" class="btn btn-outline-danger">Cerrar Sesión</a>
            </div>
        </div>

        <?php if (isset($_GET["editado"])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Producto actualizado correctamente.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET["eliminado"])): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                Producto eliminado del inventario.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Barra de búsqueda y filtros -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="productos.php" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="q" class="form-label fw-semibold">Buscar producto o cliente</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
                            <input type="text" class="form-control" id="q" name="q"
                                   value="<?= htmlspecialchars($busqueda) ?>"
                                   placeholder="Nombre, descripción o cliente...">
                        </div>
                    </div>

                    <div class="col-md-2">
                        <label for="cliente_id" class="form-label fw-semibold">Cliente</label>
                        <select class="form-select" id="cliente_id" name="cliente_id">
                            <option value="">Todos</option>
                            <?php foreach ($clientes_lista as $cli): ?>
                                <option value="<?= $cli->id ?>" <?= (string)$cliente_filtro === (string)$cli->id ? "selected" : "" ?>>
                                    <?= htmlspecialchars($cli->nombre . " " . $cli->apellido) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label for="stock" class="form-label fw-semibold">Estado de stock</label>
                        <select class="form-select" id="stock" name="stock">
                            <option value="todos" <?= $estado_stock === "todos" ? "selected" : "" ?>>Todos</option>
                            <option value="disponible" <?= $estado_stock === "disponible" ? "selected" : "" ?>>Con stock</option>
                            <option value="bajo" <?= $estado_stock === "bajo" ? "selected" : "" ?>>Stock bajo (1–5)</option>
                            <option value="agotado" <?= $estado_stock === "agotado" ? "selected" : "" ?>>Agotados (0)</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label for="vista" class="form-label fw-semibold">Sección visible</label>
                        <select class="form-select" id="vista" name="vista">
                            <option value="todo" <?= $vista === "todo" ? "selected" : "" ?>>Catálogo y Gestión</option>
                            <option value="catalogo" <?= $vista === "catalogo" ? "selected" : "" ?>>Solo Catálogo</option>
                            <option value="gestion" <?= $vista === "gestion" ? "selected" : "" ?>>Solo Gestión</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="productos.php" class="btn btn-outline-secondary" title="Limpiar filtros">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="row g-4">
            <!-- Formulario de alta -->
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="h4 text-center mb-3">Registrar Producto</h3>
                        <form method="POST">
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre del producto</label>
                                <input type="text" class="form-control" name="nombre" id="nombre" required>
                            </div>
                            <div class="mb-3">
                                <label for="precio" class="form-label">Precio</label>
                                <input type="number" step="0.01" min="0" class="form-control" name="precio" id="precio" required>
                            </div>
                            <div class="mb-3">
                                <label for="cantidad" class="form-label">Cantidad</label>
                                <input type="number" min="0" class="form-control" name="cantidad" id="cantidad" required>
                            </div>
                            <div class="mb-3">
                                <label for="descripcion" class="form-label">Descripción</label>
                                <input type="text" class="form-control" name="descripcion" id="descripcion" placeholder="Detalles o categoría breve">
                            </div>
                            <div class="mb-3">
                                <label for="cliente_reg" class="form-label">Cliente asignado</label>
                                <select class="form-select" name="cliente_id" id="cliente_reg">
                                    <option value="">-- Sin cliente asignado --</option>
                                    <?php foreach ($clientes_lista as $cli): ?>
                                        <option value="<?= htmlspecialchars($cli->id) ?>">
                                            <?= htmlspecialchars($cli->nombre . " " . $cli->apellido . " (" . $cli->dni . ")") ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100" name="btnregistrar" value="ok">
                                <i class="fa-solid fa-plus me-1"></i> Registrar Producto
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Columna principal: Catálogo y Tabla -->
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small">
                        Mostrando <strong><?= count($productos) ?></strong> producto(s)
                    </span>
                </div>

                <?php if (empty($productos)): ?>
                    <div class="card shadow-sm">
                        <div class="card-body text-center py-5">
                            <p class="text-muted mb-2">No se encontraron productos con los filtros actuales.</p>
                            <a href="productos.php" class="btn btn-sm btn-outline-primary">Ver todos los productos</a>
                        </div>
                    </div>
                <?php else: ?>

                    <!-- 1. CATÁLOGO VISUAL -->
                    <?php if ($vista === "todo" || $vista === "catalogo"): ?>
                        <div class="mb-4">
                            <h4 class="h5 fw-bold text-secondary mb-3">
                                <i class="fa-solid fa-store me-1"></i> Catálogo de Productos
                            </h4>
                            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
                                <?php foreach ($productos as $item): ?>
                                    <?php
                                    $cant = intval($item->cantidad);
                                    if ($cant <= 0) {
                                        $badge_clase = "bg-danger";
                                        $badge_texto = "Agotado";
                                    } elseif ($cant <= 5) {
                                        $badge_clase = "bg-warning text-dark";
                                        $badge_texto = "Stock bajo ($cant)";
                                    } else {
                                        $badge_clase = "bg-success";
                                        $badge_texto = "En stock ($cant)";
                                    }
                                    $nombre_cliente = trim(($item->cliente_nombre ?? "") . " " . ($item->cliente_apellido ?? ""));
                                    ?>
                                    <div class="col">
                                        <div class="card h-100 shadow-sm card-producto">
                                            <div class="card-body d-flex flex-column">
                                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                                    <h5 class="card-title mb-0 fw-semibold"><?= htmlspecialchars($item->nombre) ?></h5>
                                                    <span class="badge <?= $badge_clase ?>"><?= htmlspecialchars($badge_texto) ?></span>
                                                </div>
                                                <p class="card-text text-muted small mb-2">
                                                    <?= htmlspecialchars($item->descripcion ?: "Sin descripción") ?>
                                                </p>
                                                <p class="small mb-2 flex-grow-1">
                                                    <i class="fa-solid fa-user text-secondary me-1"></i>
                                                    <?php if ($nombre_cliente !== ""): ?>
                                                        <span class="fw-semibold text-dark"><?= htmlspecialchars($nombre_cliente) ?></span>
                                                    <?php else: ?>
                                                        <span class="text-muted fst-italic">Sin cliente</span>
                                                    <?php endif; ?>
                                                </p>
                                                <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-2">
                                                    <span class="fs-5 fw-bold text-primary">
                                                        <?= number_format((float)$item->precio, 2) ?> €
                                                    </span>
                                                    <div class="btn-group btn-group-sm">
                                                        <a href="modificar_producto.php?id=<?= urlencode($item->id) ?>"
                                                           class="btn btn-warning" title="Editar">
                                                            <i class="fa-solid fa-pen-to-square"></i>
                                                        </a>
                                                        <a onclick="return eliminar()"
                                                           href="productos.php?id=<?= urlencode($item->id) ?>"
                                                           class="btn btn-danger" title="Eliminar">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- 2. GESTIÓN DE INVENTARIO (TABLA) -->
                    <?php if ($vista === "todo" || $vista === "gestion"): ?>
                        <div class="card shadow-sm">
                            <div class="card-header bg-white py-3">
                                <h4 class="h5 fw-bold text-secondary mb-0">
                                    <i class="fa-solid fa-table-list me-1"></i> Gestión de Inventario
                                </h4>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover align-middle mb-0">
                                    <thead class="table-primary">
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col">Nombre</th>
                                            <th scope="col">Precio</th>
                                            <th scope="col">Cantidad</th>
                                            <th scope="col">Descripción</th>
                                            <th scope="col">Cliente</th>
                                            <th scope="col" class="text-center">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($productos as $datos): ?>
                                            <?php $nombre_cliente = trim(($datos->cliente_nombre ?? "") . " " . ($datos->cliente_apellido ?? "")); ?>
                                            <tr>
                                                <td><?= htmlspecialchars($datos->id) ?></td>
                                                <td class="fw-semibold"><?= htmlspecialchars($datos->nombre) ?></td>
                                                <td><?= number_format((float)$datos->precio, 2) ?> €</td>
                                                <td>
                                                    <?php if (intval($datos->cantidad) <= 0): ?>
                                                        <span class="badge bg-danger">0</span>
                                                    <?php elseif (intval($datos->cantidad) <= 5): ?>
                                                        <span class="badge bg-warning text-dark"><?= htmlspecialchars($datos->cantidad) ?></span>
                                                    <?php else: ?>
                                                        <?= htmlspecialchars($datos->cantidad) ?>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= htmlspecialchars($datos->descripcion) ?></td>
                                                <td>
                                                    <?php if ($nombre_cliente !== ""): ?>
                                                        <span class="badge bg-info text-dark">
                                                            <i class="fa-solid fa-user me-1"></i><?= htmlspecialchars($nombre_cliente) ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="text-muted small">Sin asignar</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center text-nowrap">
                                                    <a href="modificar_producto.php?id=<?= urlencode($datos->id) ?>"
                                                       class="btn btn-sm btn-warning" title="Modificar">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </a>
                                                    <a onclick="return eliminar()"
                                                       href="productos.php?id=<?= urlencode($datos->id) ?>"
                                                       class="btn btn-sm btn-danger" title="Eliminar">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>

                <?php endif; ?>
            </div>
        </div>
    </div>
     <p class="text-center mt-4 mb-0 text-secondary w-100">
            <a href="Menu.php" class="text-decoration-none">Volver</a>
        </p>

    <script>
        function eliminar() {
            return confirm("¿Estás seguro de que deseas eliminar este producto?");
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>