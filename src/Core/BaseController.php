<?php

namespace App\Core;

class BaseController {
    protected function render($template, $data = []) {
        // Start output buffering
        ob_start();
        
        // Add baseUrl to all templates
        $baseUrl = rtrim($_ENV['APP_URL'], '/');
        $data['baseUrl'] = $baseUrl;
        
        // Extract data to variables
        extract($data);
        
        // Load the template
        require $template;
        
        // Get the content and clean the buffer
        $content = ob_get_clean();
        
        // Load the layout with the content
        require __DIR__ . '/../../templates/layout.php';
    }
}
