<?php
/**
 * Contrôleur frontal : toutes les pages passent par index.php?page=...
 *
 * Model      : accès à la BDD (requêtes préparées)
 * Controller : récupère et valide les données, appelle le Model, choisit la vue
 * View       : affiche les données (échappées avec e())
 */

use Core\App;

define("ROOT", dirname(__DIR__) . "/");
require ROOT . "Core/App.php";

try {
    App::load();
    require ROOT . "Config/routeur.php";
} catch (\PDOException $exception) {
    error_log('[BAYT] ' . $exception->getMessage());
    http_response_code(503);
    echo '<!DOCTYPE html><meta charset="utf-8"><title>BAYT</title>'
        . '<p style="font-family:sans-serif;padding:2rem">La base de données est indisponible pour le moment. Réessayez dans quelques instants.</p>';
}
