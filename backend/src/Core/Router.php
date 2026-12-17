<?php

class Router
{
    private array $routes = [];

    public function addRoute(
        string $method,
        string $uri,
               $action,
               $middleware = null,
               $role_middleware = null,

    ): void
    {
        $this->routes[$method][$uri] = [
            'action' => $action,
            'middleware' => $middleware,
            'role_middleware' => $role_middleware
        ];
    }

    public function get(string $uri, $action, $middleware = null, $role_middleware = null): void
    {
        $this->addRoute('GET', $uri, $action, $middleware, $role_middleware);
    }

    public function delete(string $uri, $action, $middleware = null, $role_middleware = null): void
    {
        $this->addRoute('DELETE', $uri, $action, $middleware, $role_middleware);
    }

    public function post(string $uri, $action, $middleware = null): void
    {
        $this->addRoute('POST', $uri, $action, $middleware);
    }

    public function dispatch(string $method, string $uri): void
    {

        $routeExists = false;

        foreach ($this->routes as $routes) {
            if (array_key_exists($uri, $routes)) {
                $routeExists = true;
                break;
            }
        }

        foreach (($this->routes[$method] ?? []) as $routeUri => $route) {
            $pattern = str_replace('{id}', '(\d+)', $routeUri);
            $pattern = '/^' . str_replace('/', '\/', $pattern) . '$/';

            if (preg_match($pattern, $uri, $matches)) {
                $action = $route['action'];
                $middleware = $route['middleware'];
                $role_middleware = $route['role_middleware'];


                if ($middleware !== null) {
                    $isAuthenticated = $middleware->isAuthenticated();

                    if (!$isAuthenticated) {
                        http_response_code(401);
                        echo json_encode(['error' => 'Unauthorized']);
                        return;
                    }
                }

                if ($role_middleware !== null) {
                    $isAdmin = $role_middleware->isAdmin();

                    if (!$isAdmin) {
                        http_response_code(403);
                        echo json_encode(['error' => 'You dont have permission to access this page']);
                        return;
                    }
                }

                if (isset($matches[1])) {
                    call_user_func($action, $matches[1]);
                    return;
                }
                call_user_func($action);
                return;
            }
        }

        if ($routeExists) {
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        http_response_code(404);
        echo json_encode(['error' => 'Route not found']);
    }
}