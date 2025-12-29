<?php
namespace App\Core;

use Exception;

class Router
{
    private $routes = [
        'GET' => [],
        'POST' => [],
        'PUT' => [],
        'DELETE' => [],
        'PATCH' => []
    ];
    
    private $patterns = [
        ':id' => '([0-9]+)',
        ':slug' => '([a-z0-9-]+)',
        ':uuid' => '([a-f0-9]{8}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{12})',
        ':string' => '([a-zA-Z]+)',
        ':any' => '([^/]+)',
        ':all' => '(.*)'
    ];
    
    private $currentRoute = null;
    private $routeParams = [];
    private $namedRoutes = [];
    private $middlewares = [];
    private $groupMiddleware = [];
    private $groupPrefix = '';
    
    public function get($path, $handler, $name = null)
    {
        $this->addRoute('GET', $path, $handler, $name);
    }
    
    public function post($path, $handler, $name = null)
    {
        $this->addRoute('POST', $path, $handler, $name);
    }
    
    public function put($path, $handler, $name = null)
    {
        $this->addRoute('PUT', $path, $handler, $name);
    }
    
    public function delete($path, $handler, $name = null)
    {
        $this->addRoute('DELETE', $path, $handler, $name);
    }
    
    public function patch($path, $handler, $name = null)
    {
        $this->addRoute('PATCH', $path, $handler, $name);
    }
    
    public function any($path, $handler, $name = null)
    {
        foreach (['GET', 'POST', 'PUT', 'DELETE', 'PATCH'] as $method) {
            $this->addRoute($method, $path, $handler, $name);
        }
    }
    
    public function match($methods, $path, $handler, $name = null)
    {
        foreach ((array) $methods as $method) {
            $this->addRoute(strtoupper($method), $path, $handler, $name);
        }
    }
    
    public function group($attributes, $callback)
    {
        $previousPrefix = $this->groupPrefix;
        $previousMiddleware = $this->groupMiddleware;
        
        if (isset($attributes['prefix'])) {
            $this->groupPrefix = rtrim($this->groupPrefix, '/') . '/' . trim($attributes['prefix'], '/');
        }
        
        if (isset($attributes['middleware'])) {
            $this->groupMiddleware = array_merge($this->groupMiddleware, (array) $attributes['middleware']);
        }
        
        call_user_func($callback, $this);
        
        $this->groupPrefix = $previousPrefix;
        $this->groupMiddleware = $previousMiddleware;
    }
    
    private function addRoute($method, $path, $handler, $name = null)
    {
        // Ajouter le préfixe du groupe
        $path = $this->groupPrefix . '/' . ltrim($path, '/');
        $path = '/' . trim($path, '/');
        
        // Ajouter les middlewares du groupe
        if (!empty($this->groupMiddleware)) {
            if (!isset($this->middlewares[$method])) {
                $this->middlewares[$method] = [];
            }
            $this->middlewares[$method][$path] = $this->groupMiddleware;
        }
        
        // Convertir les paramètres de route en regex
        $regex = $this->convertToRegex($path);
        
        $this->routes[$method][$regex] = $handler;
        
        // Nommer la route si spécifié
        if ($name) {
            $this->namedRoutes[$name] = [
                'method' => $method,
                'path' => $path
            ];
        }
    }
    
    private function convertToRegex($path)
    {
        $pattern = preg_quote($path, '#');
        
        foreach ($this->patterns as $key => $regex) {
            $pattern = str_replace(preg_quote($key, '#'), $regex, $pattern);
        }
        
        return '#^' . $pattern . '$#';
    }
    
    public function dispatch()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $this->getCurrentUri();
        
        // Gérer les méthodes PUT, DELETE, PATCH via POST avec champ _method
        if ($method === 'POST' && isset($_POST['_method'])) {
            $method = strtoupper($_POST['_method']);
        }
        
        $this->currentRoute = $this->findRoute($method, $uri);
        
        if ($this->currentRoute === null) {
            throw new Exception("Route non trouvée: $method $uri", 404);
        }
        
        // Exécuter les middlewares spécifiques à la route
        $this->executeRouteMiddlewares($method, $uri);
        
        // Exécuter le handler
        return $this->executeHandler($this->currentRoute['handler']);
    }
    
    private function getCurrentUri()
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = rawurldecode($uri);
        $uri = '/' . trim($uri, '/');
        
        // Supprimer le chemin de base si l'application n'est pas à la racine
        $basePath = str_replace(['\\', '/'], '/', dirname($_SERVER['SCRIPT_NAME']));
        if ($basePath !== '/' && strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }
        
        return $uri ?: '/';
    }
    
    private function findRoute($method, $uri)
    {
        if (!isset($this->routes[$method])) {
            return null;
        }
        
        foreach ($this->routes[$method] as $pattern => $handler) {
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches); // Retirer le match complet
                
                // Extraire les noms des paramètres de la route
                preg_match_all('/:([a-z_]+)/', $this->getRoutePath($method, $pattern), $paramNames);
                $paramNames = $paramNames[1];
                
                // Associer les noms aux valeurs
                $params = [];
                foreach ($paramNames as $index => $name) {
                    if (isset($matches[$index])) {
                        $params[$name] = $matches[$index];
                    }
                }
                
                $this->routeParams = $params;
                
                return [
                    'handler' => $handler,
                    'params' => $params,
                    'pattern' => $pattern
                ];
            }
        }
        
        return null;
    }
    
    private function getRoutePath($method, $pattern)
    {
        foreach ($this->namedRoutes as $route) {
            if ($route['method'] === $method && $this->convertToRegex($route['path']) === $pattern) {
                return $route['path'];
            }
        }
        
        // Essayer de trouver dans les routes normales (moins efficace)
        foreach ($this->routes[$method] as $p => $handler) {
            if ($p === $pattern) {
                // Récupérer le chemin original (à améliorer)
                return str_replace(['#^', '$#'], '', $pattern);
            }
        }
        
        return $pattern;
    }
    
    private function executeRouteMiddlewares($method, $uri)
    {
        if (isset($this->middlewares[$method])) {
            foreach ($this->middlewares[$method] as $pattern => $middlewares) {
                if (preg_match($pattern, $uri)) {
                    foreach ((array) $middlewares as $middleware) {
                        $this->executeMiddleware($middleware);
                    }
                }
            }
        }
    }
    
    private function executeMiddleware($middleware)
    {
        if (is_string($middleware)) {
            $middlewareClass = "App\\Middleware\\{$middleware}";
            if (class_exists($middlewareClass)) {
                $middleware = new $middlewareClass();
            }
        }
        
        if (is_callable($middleware)) {
            call_user_func($middleware);
        } elseif (is_object($middleware) && method_exists($middleware, 'handle')) {
            $middleware->handle();
        }
    }
    
    private function executeHandler($handler)
    {
        if (is_callable($handler)) {
            return call_user_func_array($handler, $this->routeParams);
        }
        
        if (is_string($handler)) {
            // Format: Controller@method
            if (strpos($handler, '@') !== false) {
                list($controller, $method) = explode('@', $handler);
                
                $controllerClass = "App\\Controllers\\{$controller}";
                
                if (!class_exists($controllerClass)) {
                    throw new Exception("Controller $controllerClass non trouvé");
                }
                
                $controllerInstance = new $controllerClass();
                
                if (!method_exists($controllerInstance, $method)) {
                    throw new Exception("Méthode $method non trouvée dans $controllerClass");
                }
                
                return call_user_func_array([$controllerInstance, $method], $this->routeParams);
            }
            
            // C'est un nom de classe
            if (class_exists($handler)) {
                $instance = new $handler();
                if (method_exists($instance, '__invoke')) {
                    return call_user_func_array($instance, $this->routeParams);
                }
            }
        }
        
        throw new Exception("Handler invalide");
    }
    
    public function url($name, $params = [])
    {
        if (!isset($this->namedRoutes[$name])) {
            throw new Exception("Route nommée '$name' non trouvée");
        }
        
        $route = $this->namedRoutes[$name];
        $path = $route['path'];
        
        // Remplacer les paramètres
        foreach ($params as $key => $value) {
            $path = str_replace(":{$key}", $value, $path);
        }
        
        // Vérifier qu'il ne reste plus de paramètres non remplacés
        if (preg_match('/:[a-z_]+/', $path)) {
            throw new Exception("Paramètres manquants pour la route '$name'");
        }
        
        return $this->getBaseUrl() . $path;
    }
    
    public function getBaseUrl()
    {
        $app = Application::getInstance();
        return $app ? $app->getBaseUrl() : '';
    }
    
    public function currentRouteName()
    {
        if ($this->currentRoute === null) {
            return null;
        }
        
        foreach ($this->namedRoutes as $name => $route) {
            if ($route['path'] === $this->getRoutePath(
                array_search($this->currentRoute['pattern'], 
                $this->routes[array_key_first(array_filter($this->routes))] ?? []), 
                $this->currentRoute['pattern']
            )) {
                return $name;
            }
        }
        
        return null;
    }
    
    public function getCurrentRoute()
    {
        return $this->currentRoute;
    }
    
    public function getRouteParams()
    {
        return $this->routeParams;
    }
    
    public function getParam($name, $default = null)
    {
        return $this->routeParams[$name] ?? $default;
    }
    
    public function redirect($path, $statusCode = 302)
    {
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            $url = $path;
        } else {
            $url = $this->getBaseUrl() . '/' . ltrim($path, '/');
        }
        
        header("Location: $url", true, $statusCode);
        exit;
    }
    
    public function route($name, $params = [], $absolute = true)
    {
        $url = $this->url($name, $params);
        
        if (!$absolute) {
            $baseUrl = $this->getBaseUrl();
            if (strpos($url, $baseUrl) === 0) {
                $url = substr($url, strlen($baseUrl));
            }
        }
        
        return $url;
    }
    
    public function getRoutes()
    {
        return $this->routes;
    }
    
    public function getNamedRoutes()
    {
        return $this->namedRoutes;
    }
}
