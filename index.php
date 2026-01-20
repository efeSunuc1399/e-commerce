<?php

// Set up necessary dependencies
declare(strict_types=1); // disable type coersion

// autoload
require __DIR__ . "/vendor/autoload.php";

use \App\Framework\Router;
use \App\Framework\Dispatcher;

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$path =  strtolower(parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH));


// Dynamic routing
$router = new Router();
$router->add("Admin/{controller}/{action}", ['namespace' => 'Admin']); // Add general routes after more specific ones so they act as a fallback if none of the above routes are matched.
// $router->add("/{controller}/{id:\d+}/{action}");
// $router->add("/{controller}/{action}"); // Add general routes after more specific ones so they act as a fallback if none of the above routes are matched. 


$dispatcher = new Dispatcher($router);
$dispatcher->handle($path);