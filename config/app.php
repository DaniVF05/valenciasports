<?php
require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

define('APP_URL', $_ENV['APP_URL']);
define('APP_NAME', $_ENV['APP_NAME']);
define('BASE_PATH', __DIR__ . '/../');

session_start();

spl_autoload_register(function($class) {
    $paths = ['controllers/', 'models/'];
    foreach ($paths as $path) {
        $file = BASE_PATH . $path . $class . '.php';
        if (file_exists($file)) require_once $file;
    }
});