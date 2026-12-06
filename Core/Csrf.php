<?php
namespace Core;

/**
 * Jeton CSRF par session (synchronizer token). Toutes les requêtes POST doivent le renvoyer
 * dans le champ caché "_csrf" (voir csrf_field()).
 */
class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function isValid($token): bool
    {
        return is_string($token) && !empty($_SESSION['_csrf']) && hash_equals($_SESSION['_csrf'], $token);
    }

    /** Refuse toute requête POST dont le jeton est absent ou invalide. */
    public static function protect(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || self::isValid($_POST['_csrf'] ?? null)) {
            return;
        }
        http_response_code(419);
        Flash::add('error', 'Votre session a expiré : merci de renvoyer le formulaire.');
        header('Location: index.php');
        exit;
    }
}
