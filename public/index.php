<?php

declare(strict_types=1);

use App\Controllers\HomeController;
use App\Core\Database;
use App\Core\NotFoundException;
use App\Core\Router;
use App\Core\View;

require __DIR__ . '/../vendor/autoload.php';

$view = new View(__DIR__ . '/../views');

try {
    $pdo = Database::connect();

    $home = new HomeController($view, $pdo);

    $router = new Router();
    $router->get('/', $home->index(...));

    $path = (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    echo $router->dispatch($_SERVER['REQUEST_METHOD'], $path);
} catch (NotFoundException) {
    http_response_code(404);
    echo $view->render('errors/404', ['title' => 'Nije pronađeno']);
} catch (Throwable $e) {
    error_log((string) $e);
    http_response_code(500);
    echo $view->render('errors/500', ['title' => 'Greška']);
}