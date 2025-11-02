<?php 
    require_once('conectar.php');
    $d=new Datos();

    if(!isset($_GET['id'])){
        die("error");   
    }

    $product = $d->getDato("SELECT * FROM productos where id='".$_GET['id']."';");

    if(isset($_POST['nombre'])){

        $mensaje = "";
        if(filter_var($_POST['nombre']==false)){
            $mensaje.="El campo nombre esta vacio";
        }
        if(filter_var($_POST['precio']==false)){
            $mensaje.="El campo precio esta vacio";
        }

        if(!empty($mensaje)){
            header('Location:editar.php?error=1');
        }else{
            $sql = "UPDATE productos 
                    set nombre='".$_POST['nombre']."', 
                        precio='".$_POST['precio']."',
                        categorias_id='".$_POST['categoria_id']."'
                        where id='".$_GET['id']."';";
            
            $d->setDatos($sql);
            header("Location:productos.php");
        }
    }else{
        $categorias = $d->getDatos("SELECT * from categorias;");
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP PDO - CREATE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
<div class="container">
        <div class="card bg-primary mb-3">
            <h1>PHP PDO - EDITAR</h1>
        </div>
        <div class="card-body text-primary">
            <form action="" method="POST" name="form">
                <div class="mb-3">
                    <label for="categoria_id">Categoria</label>
                    <select name="categoria_id" id="categoria_id" class="form-control">
                        <?php 
                            foreach($categorias as $categoria){
                                ?>
                                    <option 
                                        value="<?php echo $categoria['id'] ?>"
                                        <?php echo ($product['categorias_id']) == $categoria['id'] ? 'selected="true"' : "" ?>
                                    >
                                            <?php echo $categoria['nombre'] ?>
                                    </option>
                                <?php
                            }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input 
                            type="text" 
                            class="form-control" 
                            name="nombre" 
                            id="nombre" 
                            value="<?php echo $product['nombre'];?>"
                            required
                        >
                </div>
                <div class="mb-3">
                        <label for="precio" class="form-label">Precio</label>
                        <input 
                            type="text" 
                            class="form-control" 
                            name="precio" 
                            id="precio" 
                            value="<?php echo $product['precio'];?>"
                            required
                        >
                </div>
                <hr>
                <a href="javascript:void(0)" onclick="document.form.submit()" class="btn btn-primary">Enviar</a>
            </form>
        </div>
    </div>
</body>
</html>