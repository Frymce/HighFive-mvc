<?php
namespace core;

class Router{
    //Pour chaque methode http , on stock les routes dabs un tableau assiatif, où la clé est le chemin et la valeur est l'action correspondante
    private array $routes = [
        "GET" => [  ],
        "POST" => [ ],
        "PUT" => [ ],
        "DELETE" => [ ]
    ];

    //pour enrégister une route par get
    public function get(string $path, array $action){
        $this->routes['GET'][$path] = $action;
    }

    //pour enrégister une route par post
    public function post(string $path, array $action){
        $this->routes['POST'][$path] = $action;
    }

    //pour enrégister une route
    public function getRoutes(){
        return $this->routes;
    }

    public function resolver(string $method, string $path){
        $pathKeyValue = $this->routes[$method][$path] ?? null;
       
        return $pathKeyValue;
    }

    public function dispatcher(string $method, string $path){
        
        $pathKeyValue = $this->resolver($method, $path);
        if($pathKeyValue){
            [$controllerName, $actionName] = $pathKeyValue;

            //Importation dynamique du controller
            require_once __DIR__ . "/../controllers/$controllerName.php";

            //Fully qualified class name of the controller //Nom complet de la class (car la class est dans un namespace)
            $nomComplet = "controllers\\$controllerName";


            //instance du controller 
            $controller = new $nomComplet();

            //excecution de la methode du controller
            return $controller->$actionName();
        }
        
    }
}