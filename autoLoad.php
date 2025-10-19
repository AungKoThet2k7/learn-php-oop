<?php

function autoLoader($className){
    $baseDir = __DIR__ . '/classes/'; 
    
    // Construct the file path from the class name
    $filePath = $baseDir . str_replace('\\', '/', $className) . '.php';
    
    // Check if the file exists and include it
    if (file_exists($filePath)) {
        require $filePath;
    }
}

spl_autoload_register("autoLoader");