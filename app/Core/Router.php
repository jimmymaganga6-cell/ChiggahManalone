<?php
declare(strict_types=1);

class Router
{
    private array $routes = [];
    private array $params = [];

    public function get(string $path, $handler): self
    {
        return $this->add('GET', $path, $handler);
    }

    public function post(string $path, $handler): self
    {
        return $this->add('POST', $path, $handler);
    }

    public function any(string $path, $handler): self
    {
        $this->add('GET', $path, $handler);
        $this->add('POST', $path, $handler);
        return $this;
    }

    private function add(string $method, string $path, $handler): self
    {
        $path = '/' . trim($path, '/');
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }
        $this->routes[$method][$path] = $handler;
        return $this;
    }

    public function dispatch(): void
    {
        $method = method();
        $uri = current_url_path();

        if ($uri !== '/' && is_file(ROOT . $uri)) {
            return;
        }

        $handler = $this->match($method, $uri);
        if (!$handler) {
            http_response_code(404);
            View::render('public/404', ['title' => 'Page not found'], 'public');
            return;
        }

        if (is_callable($handler)) {
            call_user_func_array($handler, $this->params);
            return;
        }

        if (is_string($handler) && strpos($handler, '@') !== false) {
            [$class, $action] = explode('@', $handler, 2);
            $controller = new $class();
            call_user_func_array([$controller, $action], $this->params);
            return;
        }

        throw new RuntimeException('Invalid route handler');
    }

    private function match(string $method, string $uri)
    {
        $routes = $this->routes[$method] ?? [];
        if (isset($routes[$uri])) {
            $this->params = [];
            return $routes[$uri];
        }
        foreach ($routes as $path => $handler) {
            $pattern = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $path);
            $pattern = '#^' . $pattern . '$#';
            if (preg_match($pattern, $uri, $m)) {
                $this->params = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
                return $handler;
            }
        }
        return null;
    }
}
