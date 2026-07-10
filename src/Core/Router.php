<?php

namespace Core;

class Router
{

    private static array $routes = [];


    public static function dispatch(string $path)
    {
        $path = self::normalizePath($path);
        $method = strtoupper($_SERVER['REQUEST_METHOD']);

        foreach (self::$routes as $route) {
            if (!preg_match("#^{$route['path']}#", $path) && $route['method'] !== $method)
                continue;
            // var_dump($route['controller']);
            [$class, $method] = $route['controller'];
            // var_dump($class);
            $controllerInstance = new $class($route['module']);

            return $controllerInstance->{$method}();
        }
    }
    private static function normalizePath(string $path)
    {
        $path = trim($path, '/');
        $path = preg_replace('#[/]{2,}#', "/", $path);

        return $path;
    }

    private static function add(string $method, string $path, array $controller, array $middleware = []): void
    {

        [$class, $function] = $controller;
        $path = self::normalizePath($path);

        $module = explode("\\", $class)[1];

        self::$routes[] = [
            "path" => $path,
            "method" => $method,
            "module" => $module,
            "data" => $data ?? [],
            "controller" => $controller,
            "middleware" => $middleware
        ];
    }

    public static function get(string $path, array $controller, $middlewares = []): void
    {
        self::add("GET", $path, $controller, $middlewares);
    }

    public static function post(string $path, array $controller, $middlewares = [])
    {
        self::add("POST", $path, $controller, $middlewares);
    }
    public static function put(string $path, array $controller, $middlewares = [])
    {
        self::add("PUT", $path, $controller, $middlewares);
    }
    public static function delete(string $path, array $controller, $middlewares = [])
    {
        self::add("DELETE", $path, $controller, $middlewares);
    }
}