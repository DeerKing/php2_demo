<?php
use App\Controllers\HomeController;
use App\Controllers\Admin\ProductController;

require_once __DIR__ . '/../env.php';
require_once __DIR__ . "/../app/helpers.php";

flash_next_request();
// Require composer autoloader
require __DIR__ . '/../vendor/autoload.php';

// Create Router instance
$router = new \Bramus\Router\Router();

// $router->get('/', function () {
//     echo "HOME PAGE";
//     die;
// });

$router->get('/', HomeController::class . '@index');
$router->get('/detail', HomeController::class . '@detail');

$router->set404(function () {
    return view('404');
});
//Route admin
$router->mount('/admin', function() use ($router){
    $router->get('/products', ProductController::class . '@index');
    $router->get('/products/add', ProductController::class . '@add');
    $router->post('/products/store', ProductController::class . '@store');
    $router->get('/products/edit/{id}', ProductController::class . '@edit');
    $router->post('/products/update/{id}', ProductController::class . '@update');
    $router->get('/products/delete/{id}', ProductController::class . '@delete');
});

// Run it!
$router->run();
