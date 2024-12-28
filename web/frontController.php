<?php
require_once __DIR__ . '/../src/Lib/Psr4AutoloaderClass.php';

// instantiate the loader
$loader = new App\SAE3\Lib\Psr4AutoloaderClass();
// register the base directories for the namespace prefix
$loader->addNamespace('App\SAE3', __DIR__ . '/../src');
// register the autoloader
$loader->register();

use App\SAE3\Controller\ControllerStation;

// On recupère l'action passée dans l'URL

if (isset($_GET['controller'])){
    $controller = $_GET['controller'];
    $controllerClassName = "App\SAE3\Controller\Controller".ucfirst($controller);
    if(isset($_GET['action'])){
        $action = $_GET['action'];
    if (method_exists($controllerClassName, $action)) {
        $controllerClassName::$action();
    } else {
        ControllerStation::error("Methode non reconnu");
    }
    }else{
        ControllerStation::error("Mettre une action non reconnu");
    }

    } else {
        ControllerStation::error("Controlleur non reconnu");
}

