<?php
define('APP_PATH', __DIR__);
define('ROOT_PATH', dirname(__DIR__));

date_default_timezone_set('Asia/Jakarta');

spl_autoload_register(function (string $class): void {
    foreach (['Core', 'Models', 'Controllers'] as $dir) {
        $file = APP_PATH . '/' . $dir . '/' . $class . '.php';
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

require APP_PATH . '/Core/helpers.php';

Env::load(ROOT_PATH . '/.env');

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
