<?php
namespace Core;

use Core\Database\Database;

/**
 * Limitation de débit simple stockée en base (table rate_limits) : on compte les tentatives
 * d'une clé (ex. "login:ip:1.2.3.4") sur une fenêtre glissante.
 */
class RateLimiter
{
    public static function tooManyAttempts(string $key, int $max, int $windowSeconds): bool
    {
        $query = Database::connection()->prepare(
            "SELECT COUNT(*) FROM rate_limits WHERE bucket = ? AND created_at > (NOW() - INTERVAL ? SECOND)"
        );
        $query->execute([$key, $windowSeconds]);
        return (int) $query->fetchColumn() >= $max;
    }

    public static function hit(string $key): void
    {
        Database::connection()->prepare("INSERT INTO rate_limits (bucket, created_at) VALUES (?, NOW())")->execute([$key]);
        if (random_int(1, 50) === 1) { // ménage occasionnel
            Database::connection()->exec("DELETE FROM rate_limits WHERE created_at < (NOW() - INTERVAL 1 DAY)");
        }
    }

    public static function clear(string $key): void
    {
        Database::connection()->prepare("DELETE FROM rate_limits WHERE bucket = ?")->execute([$key]);
    }
}
