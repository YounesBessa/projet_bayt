<?php

/**
 * Configuration de la base de données.
 *
 * Ordre de priorité : variables d'environnement (DB_HOST, DB_NAME, DB_USER, DB_PASSWORD, DB_PORT),
 * puis Config/DbConfig.local.php (ignoré par git), puis les valeurs par défaut d'un MySQL local
 * (XAMPP/MAMP : utilisateur root, sans mot de passe).
 */
$config = [
    "dbName" => "bayt",
    "dbHost" => "localhost",
    "dbPort" => "3306",
    "dbUser" => "root",
    "dbPassword" => ""
];

if (file_exists(__DIR__ . "/DbConfig.local.php")) {
    $config = array_merge($config, require __DIR__ . "/DbConfig.local.php");
}

foreach (["dbHost" => "DB_HOST", "dbPort" => "DB_PORT", "dbName" => "DB_NAME", "dbUser" => "DB_USER", "dbPassword" => "DB_PASSWORD"] as $key => $env) {
    $value = getenv($env);
    if ($value !== false && $value !== "") {
        $config[$key] = $value;
    }
}

return $config;
