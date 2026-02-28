<?php
/**
 * Configuration file to load environment variables from .env file
 */

// Path to the .env file (assuming it's in the project root)
$envFile = __DIR__ . '/../.env';

if (file_exists($envFile)) {
    // Read the .env file
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    foreach ($lines as $line) {
        // Skip comments
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        
        // Parse key=value
        $parts = explode('=', $line, 2);
        if (count($parts) === 2) {
            $key = trim($parts[0]);
            $value = trim($parts[1]);
            
            // Define as constant
            if (!defined($key)) {
                define($key, $value);
            }
        }
    }
}
?>