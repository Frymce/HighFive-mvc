
<?php
  $method = $_SERVER['REQUEST_METHOD'];
  $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

  if($method === 'GET' && $path === '/'){
    require __DIR__ . '/../views/pages/home.php';

  } else if($method === 'GET' && $path === '/about'){
    require __DIR__ . '/../views/pages/about.php';

  } else if($method === 'GET' && $path === '/projects'){
    require __DIR__ . '/../views/pages/projects.php';

  } else if($method === 'GET' && $path === '/contact'){
    require __DIR__ . '/../views/pages/contact.php';

  } else {
    echo "Page not found";
  }
  
  echo "<br>";
  echo "hello index"
?>