<?php
  require __DIR__ . '/../vendor/autoload.php';
  $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
  $dotenv->load();
 
 
  $method = $_SERVER['REQUEST_METHOD'];
  $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

  require_once __DIR__ . '/../core/Router.php';
  require_once __DIR__ . '/../routes/web.php';
  
  $routes = $router->getRoutes();
  
  $router->dispatch($method, $path);

//   echo "<pre>";
//   var_dump($routes);
//   echo "</pre>";
  

//   echo "<br>";
//   echo "<br>";
//   echo "hello index"
?>