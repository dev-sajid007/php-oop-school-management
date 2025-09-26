<?php

require_once 'autoload.php';

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\StudentController;

$router = new Router();


$router->get('/', [new HomeController(), 'index']);
$router->get('/about', [new HomeController(), 'about']);
$router->get('/students', [new StudentController(), 'list']);




$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
