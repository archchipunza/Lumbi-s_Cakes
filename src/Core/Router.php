<?php

namespace App\Core;

class Router {
    private $routes = [
        'GET' => [],
        'POST' => []
    ];

    public function get($path, $handler) {
        $this->routes['GET'][$path] = $handler;
    }

    public function post($path, $handler) {
        $this->routes['POST'][$path] = $handler;
    }

    public function handleRequest() {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Remove base path from URL
        $basePath = parse_url($_ENV['APP_URL'], PHP_URL_PATH);
        if ($basePath && strpos($path, $basePath) === 0) {
            $path = substr($path, strlen($basePath));
        }
        
        // Normalize path
        $path = '/' . trim($path, '/');
        
        if (isset($this->routes[$method][$path])) {
            $handler = $this->routes[$method][$path];
            
            if (is_array($handler)) {
                [$class, $method] = $handler;
                $controller = new $class();
                $controller->$method();
            } else {
                $handler();
            }
        } else {
            $this->handleNotFound();
        }
    }

    private function handleNotFound() {
        header("HTTP/1.0 404 Not Found");
        require __DIR__ . '/../../templates/404.php';
    }
}
