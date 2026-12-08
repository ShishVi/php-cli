<?php

declare(strict_types=1);

namespace App;

use App\Presentation\Http\Controller\UserController;
use App\Presentation\Http\Router;
use Dotenv\Dotenv;

include_once __DIR__.'/../vendor/autoload.php';

$dotenv = Dotenv::createImmutable(__DIR__.'/..');
$dotenv->load();

$container = require __DIR__.'/../config/container.php';

$controller = $container->get(UserController::class);

$router = new Router([
    ['method' => 'GET',
        'pattern' => '#^/users$#',
        'handler' => static fn () => $controller->listUsers(),
    ],
    ['method' => 'POST',
        'pattern' => '#^/users$#',
        'handler' => static fn () => $controller->createUser(),
    ],
    ['method' => 'DELETE',
        'pattern' => '#^/users/(\d+)$#',
        'handler' => static fn (string $id) => $controller->deleteUser((int) $id),
    ],
]);

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

$router->dispatch($method, $path);
