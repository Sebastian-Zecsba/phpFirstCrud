<?php
require_once('conectar.php');
session_start();
$d = new Datos();

$categoriaSeleccionada = isset($_GET['categoria_id']) ? $_GET['categoria_id'] : '';
$params = [];

if ($categoriaSeleccionada != '') {
    $sql = "
        SELECT p.id, p.nombre, p.precio, p.fecha, p.categorias_id, c.nombre AS categoria
        FROM productos p
        INNER JOIN categorias c ON c.id = p.categorias_id
        WHERE p.categorias_id = ?
        ORDER BY p.id DESC;
    ";
    $params = [$categoriaSeleccionada];
    $countSql = "SELECT COUNT(*) AS total FROM productos WHERE categorias_id = ?";
} else {
    $sql = "
        SELECT p.id, p.nombre, p.precio, p.fecha, p.categorias_id, c.nombre AS categoria
        FROM productos p
        INNER JOIN categorias c ON c.id = p.categorias_id
        ORDER BY p.id DESC;
    ";
    $countSql = "SELECT COUNT(*) AS total FROM productos";
}

$datos = $d->getDatos($sql, $params);
$count = $d->getDato($countSql, $params);

$categorias = $d->getDatos("SELECT * FROM categorias");

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <div class="card bg-primary mb-3 text-white">
            <h1 class="text-center">Productos</h1>
        </div>
        <div class="card-body">
            <div class="container">
                <div class="row">
                    <p class="col">
                        <a href="add.php" class="btn btn-success">Crear Producto</a>
                    </p>
                    <p class="col text-end">
                        Total de productos: <?php echo $count['total']; ?>
                        
                        <form action="" method="GET" name="form" class="d-inline">
                            <select name="categoria_id" id="categoria_id" onchange="this.form.submit()" class="form-select w-auto d-inline-block">
                                <option value="">-- Todas las categorías --</option>
                                <?php
                                    foreach($categorias as $categoria){
                                        $selected = ($categoriaSeleccionada == $categoria['id']) ? 'selected' : '';
                                        echo "<option value='" . htmlspecialchars($categoria['id']) . "' $selected>" . htmlspecialchars($categoria['nombre']) . "</option>";
                                    }
                                ?>
                            </select>
                        </form>
                    </p>
                </div>
            </div>

            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Categoría</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if (!empty($datos)) {
                            foreach($datos as $dato){
                    ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($dato['id']); ?></td>
                                    <td><?php echo htmlspecialchars($dato['categoria']); ?></td>
                                    <td><?php echo htmlspecialchars($dato['nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($dato['precio']); ?></td>
                                    <td><?php echo htmlspecialchars($dato['fecha']); ?></td>
                                    <td>
                                        <a href="edit.php?id=<?php echo $dato['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                                        <form action="eliminar.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="id" value="<?php echo $dato['id']; ?>">
                                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que quieres eliminar este producto?');">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                    <?php
                            }
                        } else {
                    ?>
                            <tr>
                                <td colspan="6" class="text-center">No hay productos para mostrar.</td>
                            </tr>
                    <?php
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
