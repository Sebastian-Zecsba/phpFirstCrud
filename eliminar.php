<?php
require_once('conectar.php');
session_start();

$d = new Datos();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Método no permitido.');
}

if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('Error de CSRF');
}

if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    die('ID de producto inválido.');
}

$id = $_POST['id'];

$sql = "DELETE FROM productos WHERE id = ?";
$params = [$id];
$d->setDatos($sql, $params);

header("Location: productos.php");
exit();
?>
