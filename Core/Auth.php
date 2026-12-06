<?php
namespace Core;

/**
 * Session utilisateur. Les parents (user_part) et les professionnels (user_pro) sont dans deux
 * tables différentes : le rôle stocké en session permet de savoir laquelle.
 */
class Auth
{
    public const PRO_ROLES = ['creche', 'assistantemater', 'babysitter'];

    public static function login(object $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user->id,
            'email' => $user->email,
            'prenom' => $user->prenom,
            'nom' => $user->nom,
            'nom_entreprise' => $user->nom_entreprise ?? null,
            'role' => $user->role,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
        ];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    public static function check(): bool
    {
        $user = $_SESSION['user'] ?? null;
        return !empty($user['id']) && is_numeric($user['id']) && !empty($user['email'])
            && ($user['ip'] ?? null) === ($_SERVER['REMOTE_ADDR'] ?? '');
    }

    public static function isPro(): bool
    {
        return self::check() && in_array($_SESSION['user']['role'], self::PRO_ROLES, true);
    }

    public static function isParent(): bool
    {
        return self::check() && $_SESSION['user']['role'] === 'parent';
    }

    public static function id(): ?int
    {
        return self::check() ? (int) $_SESSION['user']['id'] : null;
    }

    public static function user(): ?array
    {
        return self::check() ? $_SESSION['user'] : null;
    }
}
