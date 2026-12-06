<?php
namespace Core;

/**
 * E-mails de notification. En démo (APP_DEMO=1), ou tant que MAIL_ENABLED n'est pas à 1,
 * rien n'est envoyé : le message est seulement ajouté à storage/logs/mail.log.
 */
class Mailer
{
    public static function enabled(): bool
    {
        return getenv('APP_DEMO') !== '1' && getenv('MAIL_ENABLED') === '1';
    }

    /** Retourne true si l'e-mail est réellement parti. */
    public static function send(string $to, string $subject, string $body): bool
    {
        if (!self::enabled()) {
            $line = sprintf("[%s] To: %s | Subject: %s\n%s\n\n", date('c'), $to, $subject, $body);
            @file_put_contents(ROOT . 'storage/logs/mail.log', $line, FILE_APPEND);
            return false;
        }
        $from = getenv('MAIL_FROM') ?: 'no-reply@bayt.localhost';
        $headers = "From: BAYT <$from>\r\nContent-Type: text/plain; charset=UTF-8";
        return mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers);
    }
}
