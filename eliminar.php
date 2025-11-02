<?php 
    require_once('conectar.php');
    $d = new Datos();

    if(!isset($_GET['id'])){
        die('error');
    }

    $d->setDatos("DELETE FROM productos WHERE id='".$_GET['id']."';");
    header("Location:productos.php");
    
?>