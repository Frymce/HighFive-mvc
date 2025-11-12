<?php
namespace routes;
use core\Router;


$router = new Router();

$router->get('/', ["HomeController", 'index']);
$router->get('/about', ["HomeController", 'about']);
$router->get('/contact', ["HomeController", 'contact']);
$router->get('/projects', ["ProjectController", 'index']);
$router->get('/projects/show/{id}', ["ProjectController", 'show']);



?>