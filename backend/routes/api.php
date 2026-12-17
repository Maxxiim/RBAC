<?php

$router->post('/registration', [$controller, 'store']);
$router->post('/login', [$controller, 'login']);
$router->get('/profile', [$controller, 'profile'], $middleware);
$router->post('/logout', [$controller, 'logout'], $middleware);
$router->get('/auth/check', [$controller, 'authCheck']);
$router->get('/users', [$controller, 'getAllUsers'], $middleware, $role_middleware);
$router->get('/users/{id}', [$controller, 'getUser'], $middleware, $role_middleware);
$router->delete('/users/{id}', [$controller, 'deleteUser'], $middleware, $role_middleware);
