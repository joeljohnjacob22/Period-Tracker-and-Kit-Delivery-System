<?php
// Lightweight init file: loads config and provides autoload for classes
require_once __DIR__ . '/config/Database.php';

spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/classes/' . $class . '.php',
        __DIR__ . '/controllers/' . $class . '.php',
    ];
    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Session helper
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
