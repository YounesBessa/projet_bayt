<?php
/**
 * Petits tests sans dépendance (pas de Composer dans ce projet).
 * Usage : php tests/run.php   (code de sortie 1 en cas d'échec)
 */

define('ROOT', dirname(__DIR__) . '/');
require ROOT . 'Core/Autoloader/Autoloader.php';
require ROOT . 'Core/helpers.php';
Core\Autoloader\Autoloader::register();

$failures = 0;
$count = 0;
function check(string $label, $expected, $actual): void
{
    global $failures, $count;
    $count++;
    if ($expected !== $actual) {
        $failures++;
        echo "FAIL  $label\n      expected " . var_export($expected, true) . ", got " . var_export($actual, true) . "\n";
    } else {
        echo "ok    $label\n";
    }
}

// Téléphones stockés en chaîne (le 0 initial est conservé)
check('normalize_phone keeps the leading zero', '0639981234', normalize_phone('06 39 98 12 34'));
check('normalize_phone accepts +33', '0639981234', normalize_phone('+33 6 39 98 12 34'));
check('normalize_phone rejects 9 digits', null, normalize_phone('639981234'));
check('normalize_phone rejects letters', null, normalize_phone('06AB981234'));
check('format_phone groups by two', '06 39 98 12 34', format_phone('0639981234'));

// Échappement en sortie
check('e() escapes quotes and tags', '&lt;b&gt;L&#039;Arche &amp; co&lt;/b&gt;', e("<b>L'Arche & co</b>"));
check('e() accepts null', '', e(null));

// Montants des gardes
check('booking_amount 3h30 at 13.50', 47.25, booking_amount('2026-01-10 18:00', '2026-01-10 21:30', '13.50'));
check('booking_amount never negative', 0.0, booking_amount('2026-01-10 21:00', '2026-01-10 18:00', 12));
check('booking_duration', '3h30', booking_duration('2026-01-10 18:00', '2026-01-10 21:30'));
check('format_date in French', 'samedi 10 janvier 2026', format_date('2026-01-10'));

// Jeton CSRF
$_SESSION = [];
$token = Core\Csrf::token();
check('csrf token is 64 hex chars', 1, preg_match('/^[a-f0-9]{64}$/', $token));
check('csrf token is stable within a session', $token, Core\Csrf::token());
check('csrf accepts the session token', true, Core\Csrf::isValid($token));
check('csrf rejects a wrong token', false, Core\Csrf::isValid(str_repeat('0', 64)));
check('csrf rejects a missing token', false, Core\Csrf::isValid(null));

// Mails jamais envoyés en démo
putenv('APP_DEMO=1');
putenv('MAIL_ENABLED=1');
check('mailer disabled in demo', false, Core\Mailer::enabled());

echo "\n" . ($count - $failures) . "/$count passed\n";
exit($failures ? 1 : 0);
