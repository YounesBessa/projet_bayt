<?php

namespace App\Controller;

use App\Model\UserModelParent;
use App\Model\UserModelPro;
use Core\Auth;
use Core\Controller\Controller;
use Core\Flash;
use Core\Model\Model;
use Core\RateLimiter;

class UserController extends Controller
{
    /** Limites anti-bruteforce (fenêtre glissante de 15 min pour la connexion, 1 h pour l'inscription). */
    private const LOGIN_MAX_PER_EMAIL = 5;
    private const LOGIN_MAX_PER_IP = 20;
    private const LOGIN_WINDOW = 900;
    private const SIGNUP_MAX_PER_IP = 5;
    private const SIGNUP_WINDOW = 3600;

    private UserModelParent $userModelParent;
    private UserModelPro $userModelPro;

    public function __construct()
    {
        $this->userModelParent = new UserModelParent();
        $this->userModelPro = new UserModelPro();
    }

    /* ---------- Fiche publique d'un professionnel ---------- */

    public function showSingle(array $query): void
    {
        $pro = $this->userModelPro->readPublic((int) ($query['id'] ?? 0));
        if ($pro === null) {
            $this->notFound();
        }
        $kids = Auth::isParent() ? (new \App\Model\KidModel())->findByUser(Auth::id()) : [];
        $this->render('single', [
            'title' => pro_display_name($pro),
            'pro' => $pro,
            'kids' => $kids,
            'old' => $_SESSION['_old_booking'] ?? [],
            'errors' => $_SESSION['_booking_errors'] ?? [],
            'leaflet' => true,
            'scripts' => ['single.js'],
        ]);
        unset($_SESSION['_old_booking'], $_SESSION['_booking_errors']);
    }

    /* ---------- Connexion / déconnexion ---------- */

    public function login_parent(array $data): void
    {
        $this->login($this->userModelParent, $data, 'auth.login_parent', 'parent');
    }

    public function login_pro(array $data): void
    {
        $this->login($this->userModelPro, $data, 'auth.login_pro', 'pro');
    }

    private function login(Model $model, array $data, string $view, string $type): void
    {
        $errors = [];
        $email = mb_strtolower($this->input($data, 'email'));

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = (string) ($data['mot_de_passe'] ?? '');
            $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
            $ipKey = "login:ip:$ip";
            $emailKey = "login:$type:" . $email;

            if (RateLimiter::tooManyAttempts($ipKey, self::LOGIN_MAX_PER_IP, self::LOGIN_WINDOW)
                || RateLimiter::tooManyAttempts($emailKey, self::LOGIN_MAX_PER_EMAIL, self::LOGIN_WINDOW)) {
                http_response_code(429);
                $errors['login'] = 'Trop de tentatives de connexion. Réessayez dans 15 minutes.';
            } elseif ($email === '' || $password === '') {
                $errors['login'] = 'Veuillez renseigner les champs.';
            } else {
                $user = $model->getUserByEmail($email);
                if ($user !== null && $this->checkPassword($model, $user, $password)) {
                    RateLimiter::clear($emailKey);
                    Auth::login($user);
                    Flash::add('success', 'Bonjour ' . $user->prenom . ', vous êtes connecté(e).');
                    $this->redirect('index.php?page=dashboard');
                }
                RateLimiter::hit($ipKey);
                RateLimiter::hit($emailKey);
                $errors['login'] = "Le mot de passe et l'e-mail ne correspondent pas.";
            }
        }

        $this->render($view, ['title' => 'Connexion', 'errors' => $errors, 'email' => $email]);
    }

    /**
     * Vérifie le mot de passe. Avant 2026, le mot de passe était passé dans htmlspecialchars() et trim()
     * avant d'être haché : on accepte encore cette forme une fois, puis on re-hache la vraie valeur.
     */
    private function checkPassword(Model $model, object $user, string $password): bool
    {
        if (password_verify($password, $user->mot_de_passe)) {
            if (password_needs_rehash($user->mot_de_passe, PASSWORD_DEFAULT)) {
                $model->updateById((int) $user->id, ['mot_de_passe' => password_hash($password, PASSWORD_DEFAULT)]);
            }
            return true;
        }
        if (password_verify(htmlspecialchars(trim($password)), $user->mot_de_passe)) {
            $model->updateById((int) $user->id, ['mot_de_passe' => password_hash($password, PASSWORD_DEFAULT)]);
            return true;
        }
        return false;
    }

    public function logout(): void
    {
        $this->requirePost();
        Auth::logout();
        Flash::add('info', 'Vous êtes déconnecté(e). À bientôt !');
        $this->redirect('index.php');
    }

    /* ---------- Inscription ---------- */

    public function signup_parent(array $data): void
    {
        $errors = [];
        $old = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            [$user, $errors] = $this->validateSignup($data, $this->userModelParent, false);
            $old = $user;
            if (!$errors) {
                $user['role'] = 'parent';
                $user['mot_de_passe'] = password_hash((string) $data['mot_de_passe'], PASSWORD_DEFAULT);
                $id = $this->userModelParent->create($user);
                RateLimiter::hit('signup:ip:' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
                Auth::login($this->userModelParent->readOne($id));
                Flash::add('success', 'Bienvenue sur BAYT ! Ajoutez vos enfants pour pouvoir réserver une garde.');
                $this->redirect('index.php?page=dashboard');
            }
        }
        $this->render('auth.signup_parent', ['title' => 'Inscription parent', 'errors' => $errors, 'old' => $old]);
    }

    public function signup_pro(array $data): void
    {
        $errors = [];
        $old = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            [$user, $errors] = $this->validateSignup($data, $this->userModelPro, true);
            $old = $user;
            if (!$errors) {
                $user['mot_de_passe'] = password_hash((string) $data['mot_de_passe'], PASSWORD_DEFAULT);
                $id = $this->userModelPro->create($user);
                RateLimiter::hit('signup:ip:' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
                Auth::login($this->userModelPro->readOne($id));
                Flash::add('success', 'Bienvenue sur BAYT ! Ajoutez votre adresse pour apparaître sur la carte.');
                $this->redirect('index.php?page=show');
            }
        }
        $this->render('auth.signup_pro', ['title' => 'Inscription professionnel', 'errors' => $errors, 'old' => $old]);
    }

    /**
     * Valide le formulaire d'inscription commun aux parents et aux pros.
     *
     * @return array{0: array, 1: array} [données propres, erreurs]
     */
    private function validateSignup(array $data, Model $model, bool $isPro): array
    {
        $errors = [];
        $user = [
            'nom' => $this->input($data, 'nom'),
            'prenom' => $this->input($data, 'prenom'),
            'email' => mb_strtolower($this->input($data, 'email')),
            'tel_portable' => $this->input($data, 'tel_portable'),
            'tel_fixe' => $this->input($data, 'tel_fixe'),
        ];
        if ($isPro) {
            $user['nom_entreprise'] = $this->input($data, 'nom_entreprise');
            $user['role'] = $this->input($data, 'role');
        }
        $password = (string) ($data['mot_de_passe'] ?? '');
        $passwordConfirm = (string) ($data['password_confirm'] ?? '');

        $ipKey = 'signup:ip:' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        if (RateLimiter::tooManyAttempts($ipKey, self::SIGNUP_MAX_PER_IP, self::SIGNUP_WINDOW)) {
            http_response_code(429);
            return [$user, ['global' => 'Trop d\'inscriptions depuis votre connexion. Réessayez dans une heure.']];
        }

        $errors = $this->validationText($errors, $user['nom'], 'nom', 2, 50);
        $errors = $this->validationText($errors, $user['prenom'], 'prenom', 2, 50);
        if ($isPro) {
            if ($user['nom_entreprise'] !== '') {
                $errors = $this->validationText($errors, $user['nom_entreprise'], 'nom_entreprise', 2, 50);
            } elseif ($user['role'] === 'creche') {
                $errors['nom_entreprise'] = "Le nom de l'établissement est obligatoire pour une crèche.";
            }
            if (!in_array($user['role'], Auth::PRO_ROLES, true)) {
                $errors['role'] = 'Veuillez choisir une profession.';
            }
        }

        if ($user['email'] === '') {
            $errors['email'] = 'Veuillez renseigner un e-mail.';
        } elseif (!filter_var($user['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($user['email']) > 200) {
            $errors['email'] = 'Veuillez renseigner un e-mail valide.';
        } elseif ($model->emailExists($user['email'])) {
            $errors['email'] = 'Cet e-mail est déjà utilisé.';
        }

        $mobile = normalize_phone($user['tel_portable']);
        if ($mobile === null) {
            $errors['tel_portable'] = 'Veuillez renseigner un numéro à 10 chiffres (ex. 06 12 34 56 78).';
        } else {
            $user['tel_portable'] = $mobile;
        }
        if ($user['tel_fixe'] !== '') {
            $landline = normalize_phone($user['tel_fixe']);
            if ($landline === null) {
                $errors['tel_fixe'] = 'Numéro invalide (10 chiffres).';
            } else {
                $user['tel_fixe'] = $landline;
            }
        }

        if ($password === '' || $passwordConfirm === '') {
            $errors['mot_de_passe'] = 'Veuillez renseigner vos mots de passe.';
        } elseif ($password !== $passwordConfirm) {
            $errors['password_confirm'] = 'Veuillez renseigner des mots de passe identiques.';
        } elseif (mb_strlen($password) < 8) {
            $errors['mot_de_passe'] = 'Minimum 8 caractères.';
        }

        return [$user, $errors];
    }

    /* ---------- Mon compte ---------- */

    public function account(array $data): void
    {
        $this->requireLogin();
        $isPro = Auth::isPro();
        $model = $isPro ? $this->userModelPro : $this->userModelParent;
        $current = $model->readOne(Auth::id());
        $errors = [];
        $old = (array) $current;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = array_merge($old, [
                'nom' => $this->input($data, 'nom'),
                'prenom' => $this->input($data, 'prenom'),
                'tel_portable' => $this->input($data, 'tel_portable'),
                'tel_fixe' => $this->input($data, 'tel_fixe'),
            ]);
            $errors = $this->validationText($errors, $old['nom'], 'nom', 2, 50);
            $errors = $this->validationText($errors, $old['prenom'], 'prenom', 2, 50);
            $update = ['nom' => $old['nom'], 'prenom' => $old['prenom']];

            $mobile = normalize_phone($old['tel_portable']);
            $mobile === null ? $errors['tel_portable'] = 'Numéro invalide (10 chiffres).' : $update['tel_portable'] = $mobile;
            if ($old['tel_fixe'] === '') {
                $update['tel_fixe'] = null;
            } else {
                $landline = normalize_phone($old['tel_fixe']);
                $landline === null ? $errors['tel_fixe'] = 'Numéro invalide (10 chiffres).' : $update['tel_fixe'] = $landline;
            }

            if ($isPro) {
                $old['nom_entreprise'] = $this->input($data, 'nom_entreprise');
                $old['description'] = $this->input($data, 'description');
                $old['tarif_horaire'] = str_replace(',', '.', $this->input($data, 'tarif_horaire'));
                if ($old['nom_entreprise'] !== '') {
                    $errors = $this->validationText($errors, $old['nom_entreprise'], 'nom_entreprise', 2, 50);
                } elseif ($current->role === 'creche') {
                    $errors['nom_entreprise'] = "Le nom de l'établissement est obligatoire pour une crèche.";
                }
                if (mb_strlen($old['description']) > 1000) {
                    $errors['description'] = 'Maximum 1000 caractères.';
                }
                if ($old['tarif_horaire'] !== '' && (!is_numeric($old['tarif_horaire']) || $old['tarif_horaire'] <= 0 || $old['tarif_horaire'] > 200)) {
                    $errors['tarif_horaire'] = 'Indiquez un tarif entre 0 et 200 €.';
                }
                $update += [
                    'nom_entreprise' => $old['nom_entreprise'],
                    'description' => $old['description'],
                    'tarif_horaire' => $old['tarif_horaire'],
                ];
            }

            if (!$errors) {
                $model->updateById(Auth::id(), $update);
                $_SESSION['user']['nom'] = $update['nom'];
                $_SESSION['user']['prenom'] = $update['prenom'];
                Flash::add('success', 'Vos informations ont été enregistrées.');
                $this->redirect('index.php?page=account');
            }
        }

        $this->render('account', [
            'title' => 'Mon compte',
            'isPro' => $isPro,
            'account' => $current,
            'old' => $old,
            'errors' => $errors,
        ]);
    }
}
