<?php
// app/Core/Controller.php

class Controller {
    
    /**
     * Loads a view file and passes data to it.
     * * @param string $viewName The name of the view file (e.g., 'articles/show')
     * @param array $data Data to be passed to the view
     */
    protected function view($viewName, $data = []) {
        
        // The extract() function takes an associative array and turns it into variables.
        // E.g., ['title' => 'My Post'] becomes a variable named $title
        extract($data);
        
        // Define the path to the view file
        $viewFile = BASE_PATH . "/app/Views/{$viewName}.php";
        
        // Check if the view file actually exists before requiring it
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            die("Error: The View file '{$viewName}.php' does not exist.");
        }
    }
}