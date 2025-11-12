<?php 
namespace controllers;

class Controller{
      public function view($path, $data=[]){
        extract($data);
        require_once __DIR__ . "/../views/pages/$path.php";
    }
}