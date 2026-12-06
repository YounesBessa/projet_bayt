<?php

namespace Core\Controller;

use Core\Auth;
use Core\Flash;

class Controller
{
    /**
     * Affiche une vue dans le gabarit default.php.
     *
     * Paramètres réservés : "title" (titre de l'onglet), "scripts" (fichiers de public/assets/js à
     * charger sur CETTE page uniquement), "leaflet" (true pour charger Leaflet), "jquery".
     */
    public function render(string $view, array $params = []): void
    {
        $pathView = str_replace(".", "/", $view);
        extract($params);
        ob_start();
        require ROOT . "App/Views/$pathView.php";
        $content = ob_get_clean();
        $flashes = Flash::pull();
        require ROOT . "App/Views/default.php";
    }

    protected function redirect(string $url): never
    {
        header('Location: ' . $url);
        exit;
    }

    protected function requireLogin(): void
    {
        if (!Auth::check()) {
            Flash::add('info', 'Connectez-vous pour accéder à cette page.');
            $this->redirect('index.php?page=log');
        }
    }

    protected function requireParent(): void
    {
        $this->requireLogin();
        if (!Auth::isParent()) {
            Flash::add('error', 'Cette page est réservée aux parents.');
            $this->redirect('index.php?page=dashboard');
        }
    }

    protected function requirePro(): void
    {
        $this->requireLogin();
        if (!Auth::isPro()) {
            Flash::add('error', 'Cette page est réservée aux professionnels.');
            $this->redirect('index.php?page=dashboard');
        }
    }

    protected function requirePost(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            http_response_code(405);
            $this->redirect('index.php');
        }
    }

    /** Valeur texte nettoyée (espaces en trop retirés). Aucun encodage HTML ici : on échappe à l'affichage. */
    protected function input(array $data, string $key): string
    {
        return trim((string) ($data[$key] ?? ''));
    }

    protected function validationText(array $errors, string $value, string $key, int $min, int $max): array
    {
        if ($value === '') {
            $errors[$key] = 'Veuillez renseigner ce champ.';
        } elseif (mb_strlen($value) < $min) {
            $errors[$key] = 'Minimum ' . $min . ' caractères.';
        } elseif (mb_strlen($value) > $max) {
            $errors[$key] = 'Maximum ' . $max . ' caractères.';
        }
        return $errors;
    }

    protected function json($data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function notFound(): never
    {
        http_response_code(404);
        $this->render('not_found', ['title' => 'Page introuvable']);
        exit;
    }
}
