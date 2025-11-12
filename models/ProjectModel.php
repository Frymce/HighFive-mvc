<?php 
namespace models;
require_once __DIR__ . "/Connexion.php";


class ProjectModel{

    private $connexion;

    public function __construct(){
        $this->connexion = new Connexion();
    }

    public function all(){
        $db = $this->connexion->connect();

        $stmt = $db->query("SELECT * FROM projects ORDER BY created_at");
        return $stmt->fetchAll();
    }
    
    public function three(){
        $db = $this->connexion->connect();

        $stmt = $db->query("SELECT * FROM projects ORDER BY created_at LIMIT 3");
        return $stmt->fetchAll();
    }

    public function showById($id){
        $db = $this->connexion->connect();

        $stmt = $db->prepare("SELECT * FROM projects WHERE id = :id");
        $stmt->execute(['id' => $id]);
        // fetch() est plus approprié car nous attendons un seul résultat.
        return $stmt->fetch();
    }
}
?>
