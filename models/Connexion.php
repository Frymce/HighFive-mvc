<?php
namespace models;

class Connexion {

    private $dbhost;
    private $dbname;
    private $dbpassword;
    private $username;

    public function __construct(){
        $this->dbhost = $_ENV['DB_HOST'];
        $this->dbname = $_ENV['DB_NAME'];
        $this->dbpassword = $_ENV['DB_PASS'];
        $this->username = $_ENV['DB_USER'];
    }

    public function connect(){
        $dsn = "mysql:host=$this->dbhost;dbname=$this->dbname;charset=utf8mb4";
        try {
            $conn = new \PDO($dsn, $this->username, $this->dbpassword);
            $conn->setAttribute( \PDO::FETCH_ASSOC, \PDO::ATTR_ERRMODE);

            echo "Connexion réussie à la base de données✅✔.";
            return $conn;
        } catch (\PDOException $e) {
            echo "Erreur de connexion à la base de données : ", $e->getMessage();
            exit;
        }
    }
}