<?php
namespace routes;
use core\Router;


$router = new Router();


$router->get('/', function(){
    require __DIR__ . '/../views/pages/home.php';
});
$router->get('/about', function(){
    require __DIR__ . '/../views/pages/about.php';
});
$router->get('/projects', function(){
    require __DIR__ . '/../views/pages/projects.php';
});
$router->get('/contact', function(){
    require __DIR__ . '/../views/pages/contact.php';
});



//POST avec postman
$router->post('/', function(){
    echo "La page Post home";
});


?>

?>