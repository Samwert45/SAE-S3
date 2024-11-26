<?php

namespace App\Covoiturage\Model;

use App\Covoiturage\Config\Conf;

class Model {
    private static $instance = null;
    private $pdo;

    public static function getPdo() {
        return static::getInstance()->pdo;
    }

    public function __construct() {
        $hostname = Conf::getHostname();
        $databaseName = Conf::getDatabase();
        $login = Conf::getLogin();
        $password = Conf::getPassword();

        try {
            $this->pdo = new \PDO(
                "mysql:host=$hostname;dbname=$databaseName",
                $login,
                $password,
                array(\PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8")
            );
        } catch (\Exception $e) {
            throw new \Exception("Erreur de connexion à la base de données : " . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (is_null(static::$instance)) {
            static::$instance = new Model();
        }
        return static::$instance;
    }
}
