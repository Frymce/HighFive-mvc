<?php
namespace controllers;
require_once __DIR__ . "/controller.php";
require_once __DIR__ . "/../models/ProjectModel.php";

class HomeController extends Controller{

    private $projectModel;

    public function __construct(){
        $this->projectModel = new \models\ProjectModel();
    }

    public function index(){

      $lastprojects = $this->projectModel->three();
      $this->view('home', ["lastprojects"=> $lastprojects]);
    }

    public function about(){
        $this->view('about');
    }

    public function contact(){
        $this->view('contact');
    }
}
?>
