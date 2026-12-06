<?php

/**
 * Fonctions utilitaires disponibles partout (vues comprises).
 */

/** Échappe une valeur pour l'affichage HTML (on stocke les données brutes, on échappe en sortie). */
function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Champ caché contenant le jeton CSRF, à placer dans chaque formulaire POST. */
function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(\Core\Csrf::token()) . '">';
}

/** Affiche "06 39 98 12 34" à partir de "0639981234". */
function format_phone(?string $phone): string
{
    $digits = preg_replace('/\D/', '', (string) $phone);
    if (strlen($digits) === 10) {
        return trim(chunk_split($digits, 2, ' '));
    }
    return (string) $phone;
}

/** Normalise un numéro saisi ("06 39-98.12.34", "+33 6 39 98 12 34") en "0639981234", ou null s'il est invalide. */
function normalize_phone(?string $phone): ?string
{
    $digits = preg_replace('/\D/', '', (string) $phone);
    if (str_starts_with($digits, '33') && strlen($digits) === 11) {
        $digits = '0' . substr($digits, 2);
    }
    return preg_match('/^0[1-9]\d{8}$/', $digits) ? $digits : null;
}

function format_money($amount): string
{
    return number_format((float) $amount, 2, ',', "\u{202F}") . "\u{00A0}€";
}

/** Date en français ("samedi 12 décembre 2026"). */
function format_date(string $datetime, bool $withWeekday = true): string
{
    $date = new DateTimeImmutable($datetime);
    $days = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
    $months = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    $text = $date->format('j') . ' ' . $months[(int) $date->format('n') - 1] . ' ' . $date->format('Y');
    return $withWeekday ? $days[(int) $date->format('w')] . ' ' . $text : $text;
}

function format_time(string $datetime): string
{
    return (new DateTimeImmutable($datetime))->format('H\hi');
}

/** Libellé lisible d'un rôle. */
function role_label(?string $role): string
{
    return match ($role) {
        'creche' => 'Crèche',
        'assistantemater' => 'Assistant(e) maternel(le)',
        'babysitter' => 'Baby-sitter',
        'parent' => 'Parent',
        default => (string) $role,
    };
}

/** Nom affiché d'un professionnel : l'enseigne pour une crèche, sinon prénom + nom. */
function pro_display_name(object $pro): string
{
    if (!empty($pro->nom_entreprise)) {
        return $pro->nom_entreprise;
    }
    return trim(($pro->prenom ?? '') . ' ' . ($pro->nom ?? ''));
}

function initials(string $name): string
{
    $letters = '';
    foreach (array_slice(preg_split('/[\s-]+/u', trim($name)) ?: [], 0, 2) as $part) {
        $letters .= mb_strtoupper(mb_substr($part, 0, 1));
    }
    return $letters;
}

function is_demo(): bool
{
    return getenv('APP_DEMO') === '1';
}

/** Âge lisible d'un enfant ("3 ans", "8 mois"). */
function child_age(string $birthdate): string
{
    $diff = (new DateTimeImmutable($birthdate))->diff(new DateTimeImmutable('today'));
    if ($diff->y >= 1) {
        return $diff->y . ' an' . ($diff->y > 1 ? 's' : '');
    }
    return max(1, $diff->m) . ' mois';
}

/** Montant d'une garde : durée en heures × tarif horaire, arrondi au centime. */
function booking_amount(string $start, string $end, $hourlyRate): float
{
    $minutes = ((new DateTimeImmutable($end))->getTimestamp() - (new DateTimeImmutable($start))->getTimestamp()) / 60;
    return round(max(0, $minutes) / 60 * (float) $hourlyRate, 2);
}

/** Durée lisible ("3h30"). */
function booking_duration(string $start, string $end): string
{
    $minutes = (int) (((new DateTimeImmutable($end))->getTimestamp() - (new DateTimeImmutable($start))->getTimestamp()) / 60);
    return intdiv($minutes, 60) . 'h' . ($minutes % 60 ? sprintf('%02d', $minutes % 60) : '');
}

/** Message d'erreur d'un champ de formulaire (vide si pas d'erreur). */
function field_error(array $errors, string $key): string
{
    return empty($errors[$key]) ? '' : '<span class="error" role="alert">' . e($errors[$key]) . '</span>';
}

/** Badge HTML du statut d'une réservation. */
function booking_status_badge(object $booking): string
{
    [$label, $class] = match (true) {
        $booking->statut === 'confirmee' && (bool) $booking->terminee => ['Terminée', 'done'],
        $booking->statut === 'confirmee' => ['Confirmée', 'ok'],
        $booking->statut === 'en_attente' && strtotime($booking->debut) <= time() => ['Expirée', 'off'],
        $booking->statut === 'en_attente' => ['En attente', 'wait'],
        $booking->statut === 'refusee' => ['Refusée', 'off'],
        $booking->statut === 'annulee' => ['Annulée', 'off'],
        default => [$booking->statut, 'off'],
    };
    return '<span class="status status-' . $class . '">' . e($label) . '</span>';
}

/** Comptes de démonstration (affichés seulement si APP_DEMO=1). */
function demo_accounts(): array
{
    return [
        'parent' => ['email' => 'parent.demo@example.com', 'password' => 'demo-password', 'label' => 'Parent : Sophie Martin'],
        'pro' => ['email' => 'sitter.demo@example.com', 'password' => 'demo-password', 'label' => 'Baby-sitter : Camille Lefèvre'],
    ];
}
