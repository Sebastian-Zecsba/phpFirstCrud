<?php
require_once('error_handler.php');

abstract class Conectar {
    private $con;

    public function conectar() {
        require_once('config.php');
        try {
            $this->con = new PDO("mysql:dbname=".DB_NAME.";host=".DB_HOST, DB_USER, DB_PASS);
            $this->con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            customErrorHandler($e);
        }
        return $this->con;
    }

    public function setNames() {
        return $this->con->query("SET NAMES 'utf8'");
    }
}

class Datos extends Conectar {
    private $bd;

    public function __construct() {
        $this->bd = self::conectar();
        self::setNames();
    }

    public function getDatos($sql, $params = []) {
        try {
            $stmt = $this->bd->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            customErrorHandler($e);
        }
    }

    public function getDato($sql, $params = []) {
        try {
            $stmt = $this->bd->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            customErrorHandler($e);
        }
    }

    public function setDatos($sql, $params = []) {
        try {
            $stmt = $this->bd->prepare($sql);
            $stmt->execute($params);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            customErrorHandler($e);
        }
    }
}
