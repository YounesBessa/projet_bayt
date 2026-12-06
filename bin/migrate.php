<?php
/**
 * Met à jour une base existante (schéma de 2021) en appliquant migrations/*.sql dans l'ordre.
 * Usage : php bin/migrate.php
 */

require __DIR__ . '/bootstrap.php';

$pdo = wait_for_database();
$pdo->exec("CREATE TABLE IF NOT EXISTS schema_migrations (
    name VARCHAR(190) NOT NULL PRIMARY KEY,
    applied_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$applied = $pdo->query("SELECT name FROM schema_migrations")->fetchAll(PDO::FETCH_COLUMN);
$files = glob(ROOT . 'migrations/*.sql');
sort($files);

$count = 0;
foreach ($files as $file) {
    $name = basename($file);
    if (in_array($name, $applied, true)) {
        continue;
    }
    echo "Applying $name\n";
    run_sql_file($pdo, $file);
    $pdo->prepare("INSERT INTO schema_migrations (name) VALUES (?)")->execute([$name]);
    $count++;
}
echo $count ? "$count migration(s) applied.\n" : "Database already up to date.\n";
