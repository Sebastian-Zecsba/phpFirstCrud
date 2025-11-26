<?php
require_once('conectar.php');
session_start();

$d = new Datos();
$errors = [];

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID de producto inválido.");
}

$id = $_GET['id'];

if (isset($_POST['submit'])) {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('Error de CSRF');
    }

    $nombre = trim($_POST['nombre']);
    $precio = trim($_POST['precio']);
    $categoria_id = $_POST['categoria_id'];

    if (empty($nombre)) {
        $errors[] = "El campo nombre está vacío.";
    }
    if (empty($precio) || !is_numeric($precio)) {
        $errors[] = "El campo precio está vacío o no es un número válido.";
    }
    if (empty($categoria_id)) {
        $errors[] = "Debe seleccionar una categoría.";
    }

    if (empty($errors)) {
        $sql = "UPDATE productos SET nombre = ?, precio = ?, categorias_id = ? WHERE id = ?";
        $params = [$nombre, $precio, $categoria_id, $id];
        $d->setDatos($sql, $params);
        header("Location: productos.php");
        exit;
    }
}

// Generate CSRF token
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

$product = $d->getDato("SELECT * FROM productos WHERE id = ?", [$id]);
$categorias = $d->getDatos("SELECT * FROM categorias");

if (!$product) {
    die("Producto no encontrado.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP PDO - EDITAR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
<div class="container">
    <div class="card bg-primary mb-3 text-white">
        <h1 class="text-center">Editar Producto</h1>
    </div>
    <div class="card-body">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <form action="edit.php?id=<?php echo htmlspecialchars($id); ?>" method="POST" name="form">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <div class="mb-3">
                <label for="categoria_id">Categoría</label>
                <select name="categoria_id" id="categoria_id" class="form-control">
                    <?php foreach($categorias as $categoria): ?>
                        <option value="<?php echo htmlspecialchars($categoria['id']); ?>" <?php echo ($product['categorias_id'] == $categoria['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($categoria['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" name="nombre" id="nombre" value="<?php echo htmlspecialchars($product['nombre']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="precio" class="form-label">Precio</label>
                <input type="text" class="form-control" name="precio" id="precio" value="<?php echo htmlspecialchars($product['precio']); ?>" required>
            </div>
            <hr>
            <input type="submit" name="submit" class="btn btn-primary" value="Actualizar">
        </form>
    </div>
</div>
</body>
</html>
