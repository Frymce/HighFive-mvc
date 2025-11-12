<?php
namespace controllers;
require_once __DIR__ . "/controller.php";
require_once __DIR__ . "/../models/ProjectModel.php";

class ProjectController extends Controller {

    private $projectModel;

    public function __construct(){
        $this->projectModel = new \models\ProjectModel();
    }

    public function index() {
      
        $projects = $this->projectModel->all();
        $this->view('projects', ["projects"=> $projects]);
    }

    public function show($id) {
        $project = $this->projectModel->showById($id);
        $this->view('showproject', ["project"=> $project]);
    }
}




?>
