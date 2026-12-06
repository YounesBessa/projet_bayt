<?php
namespace Core;

use Core\Autoloader\Autoloader;

class App
{
    public static function load(): void
    {
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        ]);
        session_start();
        require __DIR__ . "/Autoloader/Autoloader.php";
        require_once __DIR__ . "/helpers.php";
        Autoloader::register();
        Csrf::protect();
    }
}
