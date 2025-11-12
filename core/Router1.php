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
    public function get(string $path, callable $action){
        $this->routes['GET'][$path] = $action;
    }

    //pour enrégister une route par post
    public function post(string $path, callable $action){
        $this->routes['POST'][$path] = $action;
    }

    //pour enrégister une route
    public function getRoutes(){
        return $this->routes;
    }

    public function resolver(string $method, string $path){
        $action = $this->routes[$method][$path] ?? null;
        if(!is_callable($action)){
            throw new \Exception('Page not found');
        }
        return $action();
    }
}