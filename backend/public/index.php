<?php

require_once __DIR__ . "/../src/Database/Connection.php";
require_once __DIR__ . "/../src/Repositories/UserRepository.php";
require_once __DIR__ . "/../src/Services/UserService.php";
require_once __DIR__ . "/../src/Controllers/UserController.php";
require_once __DIR__ . "/../src/Core/Router.php";
require_once __DIR__ . "/../src/Middleware/AuthMiddleware.php";
require_once __DIR__ . "/../src/Middleware/RoleMiddleware.php";

try {
    header('Access-Control-Allow-Origin: http://localhost:5173');
    header('Access-Control-Allow-Credentials: true');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-CSRF-Token, Origin');

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(204);
        exit;
    }

    $pdo = Connection::connect();

    $repository = new UserRepository($pdo);

    $service = new UserService($repository);

    $controller = new UserController($service);

    $middleware = new AuthMiddleware();

    $role_middleware = new RoleMiddleware($service);

    $router = new Router();

    require_once __DIR__ . "/../routes/api.php";

    $router->dispatch(
        $_SERVER['REQUEST_METHOD'],
        $_SERVER['REQUEST_URI']
    );

} catch (PDOException $e) {
    echo $e->getMessage();
}