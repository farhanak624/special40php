<?php

namespace Core;

use App\Routes;
use Core\Error\Handler;
use Exception;
use Throwable;


class Router {

    public array $routes = [];
    protected array $params = [];

    /**
     * Inject application routes
     */
    public function __construct()
    {

        $appRoutes = Routes::getRoutes();
        foreach ($appRoutes as $route => $params) {
            $this->add($route, $params);
        }
        $this->add('{controller}/{action}');
        $this->add('{controller}', ['action' => 'index']);
        $this->add('', ['controller' => 'Index', 'action' => 'index']);
    }

    /**
     * Add a route to the routing table
     */
    public function add(string $route, array $params = []): void
    {
        // Convert the route to a regular expression: escape forward slashes
        $route = preg_replace('/\//', '\\/', $route);
        // Convert variables e.g. {controller}
        $route = preg_replace('/\{([\w]+)\}/', '(?P<\1>[\w-]+)', $route);
        // Convert variables with custom regular expressions e.g. {id:\d+}
        $route = preg_replace('/\{([\w]+):([^\}]+)\}/', '(?P<\1>\2)', $route);
        // Add start and end delimiters, and case-insensitive flag
        $route = '/^' . $route . '$/i';
        $this->routes[$route] = $params;
    }

    /**
     * Inject application routes
     * @param array $routes
     * @return void
     */
   /* public function injectAppRoutes(array $routes): void
    {
        foreach ($routes as $key => $value) {
            $this->add($key, $value);
        }
    }*/

    /**
     * Get all the routes from the routing table
     */
    public function getRoutes(): array {
        return $this->routes;
    }

    /**
     * Match the URL to a route in the routing table, setting $params if a route is found
     */
    public function match(string $url): bool {
        foreach ($this->routes as $route => $params) {
            if (preg_match($route, $url, $matches)) {
                foreach ($matches as $key => $match) {
                    if (is_string($key)) {
                        $params[$key] = $match;
                    }
                }
                $this->params = $params;
                return true;
            }
        }
        return false;
    }

    /**
     * Get the currently matched parameters
     */
    public function getParams(): array {
        return $this->params;
    }

    /**
     * Dispatch the route, creating the controller object and running the action method
     */
    public function dispatch(string $url): void
    {
        try {
            $url = $this->removeQueryStringVariables($url);

            if ($this->match($url)) {
                $controller = $this->params['controller'] ?? null;
                if (!$controller) {
                    throw new Exception('Controller not specified', ResponseCodes::$badRequest['code']);
                }

                $controller = $this->convertToStudlyCaps($controller);
                $controller = $this->getNamespace() . $controller;

                if (class_exists($controller)) {
                    $controllerObject = new $controller();
                    $controllerObject->setRouteParams($this->params);

                    $action = $this->params['action'] ?? null;
                    if (!$action) {
                        throw new Exception('Action not specified', ResponseCodes::$badRequest['code']);
                    }

                    $action = $this->convertToCamelCase($action);
                    if (preg_match('/action$/i', $action) == 0) {
                        $controllerObject->$action();
                    } else {
                        throw new Exception('Invalid action', ResponseCodes::$notFound['code']);
                    }
                } else {
                    throw new Exception("Controller class $controller not found", ResponseCodes::$notFound['code']);
                }
            } else {
                throw new Exception('No route matched.', ResponseCodes::$notFound['code']);
            }
        } catch (Throwable $e) {
            Handler::exceptionHandler($e);
        }
    }

    /**
     * Convert a string with hyphens to StudlyCaps
     */
    protected function convertToStudlyCaps(string $string): string {
        return str_replace(' ', '', ucwords(str_replace('-', ' ', $string)));
    }

    /**
     * Convert a string with hyphens to camelCase
     */
    protected function convertToCamelCase(string $string): string {
        return lcfirst($this->convertToStudlyCaps($string));
    }

    /**
     * Remove the query string variables from the URL (if any). As a result, the URL will be cleaned for routing.
     */
    protected function removeQueryStringVariables(string $url): string {
        if ($url !== '') {
            $parts = explode('&', $url, 2);

            if (!str_contains($parts[0], '=')) {
                $url = $parts[0];
            } else {
                $url = '';
            }
        }

        return $url;
    }

    /**
     * Get the namespace for the controller class. The namespace defined in the route parameters is added if present.
     */
    protected function getNamespace(): string {
        $namespace = 'App\Controllers\\';

        if (!empty($this->params['namespace'])) {
            $namespace .= $this->params['namespace'] . '\\';
        }

        return $namespace;
    }
}
