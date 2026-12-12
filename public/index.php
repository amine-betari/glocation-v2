<?php

use App\Kernel;

// Let PHP's built-in web server serve existing static files directly.
// Without this guard, CSS/JS/image requests are executed as PHP through the
// front controller and browsers reject them because of the wrong MIME type.
if (PHP_SAPI === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    if (is_string($path) && '/' !== $path && is_file(__DIR__.$path)) {
        return false;
    }
}

require_once dirname(__DIR__).'/vendor/autoload_runtime.php';

return static function (array $context) {
    date_default_timezone_set($context['APP_TIMEZONE'] ?? 'Europe/Paris');

    return new Kernel($context['APP_ENV'], (bool) $context['APP_DEBUG']);
};
