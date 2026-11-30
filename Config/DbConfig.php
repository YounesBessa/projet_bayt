<?php

/**
 * Configuration de la base de données.
 *
 * Valeurs par défaut pour un MySQL local (XAMPP/MAMP : utilisateur root, sans mot de passe).
 * Pour d'autres identifiants, copier Config/DbConfig.local.example.php en
 * Config/DbConfig.local.php (ignoré par git) et l'adapter.
 */
$config = [
    "dbName" => "bayt",
    "dbHost" => "localhost",
    "dbUser" => "root",
    "dbPassword" => ""
];

if (file_exists(__DIR__ . "/DbConfig.local.php")) {
    $config = array_merge($config, require __DIR__ . "/DbConfig.local.php");
}
