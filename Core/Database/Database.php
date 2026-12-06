<?php
namespace Core\Database;

class Database
{
    private static ?\PDO $shared = null;

    public \PDO $pdo;

    /**
     * Connexion PDO partagée (une seule connexion par requête HTTP).
     */
    public function __construct()
    {
        $this->pdo = self::connection();
    }

    public static function connection(): \PDO
    {
        if (self::$shared === null) {
            $config = require ROOT . "Config/DbConfig.php";
            $dsn = sprintf(
                "mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4",
                $config["dbHost"],
                $config["dbPort"] ?? "3306",
                $config["dbName"]
            );
            self::$shared = new \PDO($dsn, $config["dbUser"], $config["dbPassword"], [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_OBJ,
            ]);
            // NOW() côté SQL doit utiliser le même fuseau que PHP (les dates sont créées en PHP)
            self::$shared->exec("SET time_zone = '" . date('P') . "'");
        }
        return self::$shared;
    }

    /**
     * Requête de lecture préparée.
     *
     * @return object|array|false
     */
    public function getData(string $statement, bool $one = false, array $values = [])
    {
        $query = $this->pdo->prepare($statement);
        $query->execute($values);

        if ($one) {
            return $query->fetch();
        }
        return $query->fetchAll();
    }

    /**
     * Requête d'écriture préparée. Retourne le nombre de lignes affectées.
     */
    public function postData(string $statement, array $values = []): int
    {
        $prepare = $this->pdo->prepare($statement);
        $prepare->execute($values);
        return $prepare->rowCount();
    }

    public function lastInsertId(): int
    {
        return (int) $this->pdo->lastInsertId();
    }
}
