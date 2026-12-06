<?php
/** Chargement commun aux scripts en ligne de commande (bin/*.php). */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

define('ROOT', dirname(__DIR__) . '/');
require ROOT . 'Core/Autoloader/Autoloader.php';
require_once ROOT . 'Core/helpers.php';
Core\Autoloader\Autoloader::register();

/** Exécute un fichier SQL contenant plusieurs requêtes séparées par ";" en fin de ligne. */
function run_sql_file(PDO $pdo, string $file): void
{
    $sql = preg_replace('/^\s*--.*$/m', '', file_get_contents($file));
    foreach (preg_split('/;\s*$/m', $sql) as $statement) {
        if (trim($statement) !== '') {
            $pdo->exec($statement);
        }
    }
}

/** Attend que la base réponde (utile au démarrage du conteneur). */
function wait_for_database(int $seconds = 60): PDO
{
    $deadline = time() + $seconds;
    while (true) {
        try {
            return Core\Database\Database::connection();
        } catch (PDOException $exception) {
            if (time() >= $deadline) {
                throw $exception;
            }
            fwrite(STDERR, "Waiting for the database...\n");
            sleep(2);
        }
    }
}
