<?php 
    require_once('conectar.php');
    $d=new Datos();

    $categoriaSeleccionada = isset($_GET['categoria_id']) ? $_GET['categoria_id'] : '';

    if ($categoriaSeleccionada != '') {
        $datos = $d->getDatos("
            SELECT productos.id, productos.nombre, productos.precio, productos.fecha, productos.categorias_id, categorias.nombre AS categoria 
            FROM productos
            INNER JOIN categorias ON categorias.id = productos.categorias_id
            WHERE productos.categorias_id = '$categoriaSeleccionada'
            ORDER BY productos.id DESC;
        ");
        $count = $d->getDatos("SELECT COUNT(*) AS total FROM productos WHERE categorias_id = '$categoriaSeleccionada'");
    } else {
        $datos = $d->getDatos("
            SELECT productos.id, productos.nombre, productos.precio, productos.fecha, productos.categorias_id, categorias.nombre AS categoria 
            FROM productos
            INNER JOIN categorias ON categorias.id = productos.categorias_id
            ORDER BY productos.id DESC;
        ");
        $count = $d->getDatos("SELECT COUNT(*) AS total FROM productos");
    }


    $categorias = $d->getDatos("SELECT * FROM categorias");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <div class="card bg-primary mb-3">
            <h1>PHP PDO</h1>
        </div>
        <div class="card-body text-primary">
            <div class="container">
                <div class="row">
                    <p class="col">
                        <a href="add.php" class="btn btn-success">Crear</a>
                    </p>
                    <p class="col text-black">
                        Total de productos: <?php echo $count[0]['total'] ?>
                        
                        <form action="" method="GET" name="form">
                            <select name="categoria_id" id="categoria_id" onchange="this.form.submit()">
                                <option value="">-- Todas las categorías --</option>
                                    <?php 
                                        foreach($categorias as $categoria){
                                            $selected = ($categoriaSeleccionada == $categoria['id']) ? 'selected' : '';
                                            echo "<option value='{$categoria['id']}' $selected>{$categoria['nombre']}</option>";
                                        }
                                    ?>
                            </select>
                        </form>

                    </p>
                </div>
            </div>

            <table class="table table-bordered table-striped table-hover">
                    <th>ID</th>
                    <th>Categoria</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Fecha</th>
                    <th>Acciones</th>

                    <tbody>
                        <?php 
                            foreach($datos as $dato){
                                ?>
                                    <tr>
                                        <td><?php echo $dato['id'] ?></td>
                                        <td><?php echo $dato['categoria'] ?></td>
                                        <td><?php echo $dato['nombre'] ?></td>
                                        <td><?php echo $dato['precio'] ?></td>
                                        <td><?php echo $dato['fecha'] ?></td>
                                        <td>
                                            <a 
                                                href="edit.php?id=<?php echo $dato['id']?>" 
                                                class="btn btn-warning btn-sm"
                                            > Editar</a>
                                            <a 
                                                href="eliminar.php?id=<?php echo $dato['id']?>" 
                                                class="btn btn-danger btn-sm">Eliminar</a>
                                        </td>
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