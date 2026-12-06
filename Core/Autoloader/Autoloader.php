<?php
namespace Core\Autoloader;

class Autoloader
{
    public static function autoload($class)
    {
        $file = ROOT . str_replace('\\', '/', $class) . '.php';
        if (is_file($file)) {
            require_once $file;
        }
    }

    public static function register()
    {
        spl_autoload_register([__CLASS__, 'autoload']);
    }
}
