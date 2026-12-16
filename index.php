<?php
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);


require_once 'core/controller.php';
require_once 'core/database.php';
require_once 'core/identifier.php';

if (isset($_GET['url']))
    $url = explode('/', rtrim($_GET['url'], '/'));
else
    $url = array();

if (!empty($url[0])) {
    $rawName = $url[0];
    $controllerName = ucfirst($rawName);
    if($controllerName == "Productcontroller"){
        $controllerName = "ProductController";
    }
    if (isset($url[1])) {
        $method = $url[1];
    } else {
        $method = "index";
    }  
    $params = array_slice($url, 2);
    $controllerFile = "controllers/$rawName.php";  
}

else {
    require_once 'views/home.php';
    exit;
}

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();

    if (method_exists($controller, $method)) {
        call_user_func_array([$controller, $method], $params);
    } else {
        http_response_code(404);
        echo "Method not found!";
    }
} else {
    http_response_code(404);
    echo "Controller not found!";
}
ob_end_flush();
?>