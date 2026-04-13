<?php
// app/Core/Router.php

class Router {
    // This array will hold all our registered routes
    protected $routes = [];

    // Method to register a GET route
    public function get($uri, $controller) {
        $this->routes[] = [
            'uri' => $uri,
            'controller' => $controller,
            'method' => 'GET'
        ];
    }

    // Method to register a POST route (for submitting forms)
    public function post($uri, $controller) {
        $this->routes[] = [
            'uri' => $uri,
            'controller' => $controller,
            'method' => 'POST'
        ];
    }

    // The dispatch method finds a match and executes the controller
    // app/Core/Router.php (Update the dispatch method)

    // app/Core/Router.php

    public function dispatch($uri) {
        $requestMethod = $_SERVER['REQUEST_METHOD'];

        foreach ($this->routes as $route) {
            
            // 1. Create the regex pattern to detect dynamic URLs (like {slug})
            // This is the $pattern variable that went missing!
            $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<\1>[a-zA-Z0-9_-]+)', $route['uri']);
            $pattern = "#^" . $pattern . "$#";

            // 2. Check if the current URL matches this regex pattern
            if ($route['method'] === $requestMethod && preg_match($pattern, $uri, $matches)) {
                
                // Extract only the named parameters (like 'slug' => 'testing-my-new-setup')
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                // Split the string "ArticleController@show" into its class and method
                $action = explode('@', $route['controller']);
                $controllerName = $action[0]; 
                $methodName = $action[1];     

                // Define where this controller file should be
                $controllerFile = BASE_PATH . "/app/Controllers/{$controllerName}.php";

                if (file_exists($controllerFile)) {
                    require_once $controllerFile;
                    
                    // Instantiate the class and call the method
                    $controller = new $controllerName();
                    $controller->$methodName($params);
                    return; // Stop the loop once a match is found and executed
                } else {
                    die("Error: Controller file {$controllerName}.php not found.");
                }
            }
        }

        // If the loop finishes and no route matched, show the 404 page
        $this->abort();
    }

    // Handle 404 Not Found
    protected function abort($code = 404) {
        http_response_code($code);
        echo "<h1>404 - Page Not Found</h1>";
        die();
    }
}