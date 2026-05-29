<?php

namespace Core;

class Router
{

    public static array $routes = [];


    public static function dispatch(string $path)
    {
        $path = self::normalizePath($path);
        $method = strtoupper($_SERVER['REQUESTMETHOD']);

        foreach (self::$routes as $route) {
            if (!preg_match("#^{$route['path']}#", $path) && $route['method'] !== $method)
                continue;

            [$class, $function] = $route['controller'];

            $controllerInstance = new $class;

            $controllerInstance->{$function}();
        }
    }     private static function normalizePath(string $path)
    {
        $path = trim($path, '/');
        $path = "#{$path}#";
        $path = preg_replace('#[/]{2,}#', "/", $path);

        return $path;
    }

    private static function add(string $method, string $path, array $controller, array $middleware = []): void
    {
        $path = self::normalizePath($path);

        self::$routes[] = [
            "path" => $path,
            "method" => $method,
            "controller" => $controller,
            "middleware" => $middleware
        ];

    }

    public static function get(string $path, array $controller, $middlewares = []): void
    {
        self::add($path, "GET", $controller, $middlewares);
    }

    public static function post(string $path, array $controller, $middlewares = [])
    {
        self::add($path, "POST", $controller, $middlewares);
    }
    public static function put(string $path, array $controller, $middlewares = [])
    {
        self::add($path, "PUT", $controller, $middlewares);
    }
    public static function delete(string $path, array $controller, $middlewares = [])
    {
        self::add($path, "DELETE", $controller, $middlewares);
    }
}