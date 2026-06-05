<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, array|string|\Closure $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    public function post(string $path, array|string|\Closure $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    public function put(string $path, array|string|\Closure $handler): void
    {
        $this->addRoute('PUT', $path, $handler);
    }

    public function delete(string $path, array|string|\Closure $handler): void
    {
        $this->addRoute('DELETE', $path, $handler);
    }

    private function addRoute(string $method, string $path, array|string|\Closure $handler): void
    {
        $this->routes[] = [
            'method'  => $method,
            'path'    => $path,
            'handler' => $handler,
            'pattern' => $this->buildPattern($path),
        ];
    }

    private function buildPattern(string $path): string
    {
        $pattern = preg_replace('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', '(?P<$1>[^/]+)', $path);
        return '#^' . $pattern . '$#';
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Remover prefixo /public se acessado diretamente
        $uri = preg_replace('#^/public#', '', $uri);
        $uri = '/' . trim($uri, '/');
        if ($uri === '') {
            $uri = '/';
        }

        // Suporte a _method para PUT/DELETE via formulário
        if ($method === 'POST' && isset($_POST['_method'])) {
            $method = strtoupper($_POST['_method']);
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            if (preg_match($route['pattern'], $uri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                $this->callHandler($route['handler'], $params);
                return;
            }
        }

        http_response_code(404);
        $this->render404();
    }

    private function callHandler(array|string|\Closure $handler, array $params): void
    {
        if ($handler instanceof \Closure) {
            call_user_func_array($handler, $params);
            return;
        }

        if (is_string($handler)) {
            [$class, $method] = explode('@', $handler);
            $handler = [$class, $method];
        }

        [$class, $method] = $handler;

        if (!class_exists($class)) {
            http_response_code(500);
            die("Controller não encontrado: {$class}");
        }

        $controller = new $class();

        if (!method_exists($controller, $method)) {
            http_response_code(500);
            die("Método não encontrado: {$method}");
        }

        call_user_func_array([$controller, $method], $params);
    }

    private function render404(): void
    {
        $view = VIEWS_PATH . '/errors/404.php';
        if (file_exists($view)) {
            require $view;
        } else {
            echo '<h1>404 - Página não encontrada</h1>';
        }
    }
}
