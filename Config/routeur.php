<?php

/**
 * Routage : index.php?page=...
 */

use App\Controller\BookingController;
use App\Controller\HomeController;
use App\Controller\KidController;
use App\Controller\LocalisationController;
use App\Controller\UserController;

$page = !empty($_GET["page"]) ? (string) $_GET["page"] : "home";

switch ($page) {
    // Pages publiques
    case 'home':
        (new HomeController())->home($_GET);
        break;
    case 'about':
        (new HomeController())->about();
        break;
    case 'us':
        (new HomeController())->us();
        break;
    case 'sign':
        (new HomeController())->sign();
        break;
    case 'log':
        (new HomeController())->log();
        break;
    case 'map': // JSON des professionnels pour la carte
        (new LocalisationController())->showJson($_GET);
        break;
    case 'single': // fiche d'un professionnel
        (new UserController())->showSingle($_GET);
        break;

    // Authentification
    case 'registration_parent':
        (new UserController())->signup_parent($_POST);
        break;
    case 'registration_pro':
        (new UserController())->signup_pro($_POST);
        break;
    case 'login_parent':
        (new UserController())->login_parent($_POST);
        break;
    case 'login_pro':
        (new UserController())->login_pro($_POST);
        break;
    case 'logout':
        (new UserController())->logout();
        break;

    // Espace connecté
    case 'dashboard':
        (new HomeController())->dash();
        break;
    case 'account':
        (new UserController())->account($_POST);
        break;
    case 'kid':
        (new KidController())->addKid($_POST);
        break;
    case 'all_kid':
        (new KidController())->getAllKid();
        break;
    case 'show': // formulaire de localisation (pro)
        (new LocalisationController())->show();
        break;
    case 'insert':
        (new LocalisationController())->insert($_POST);
        break;
    case 'book':
        (new BookingController())->create($_POST);
        break;
    case 'bookings': // planning (pro) / mes réservations (parent)
        (new BookingController())->planning();
        break;
    case 'booking_status':
        (new BookingController())->updateStatus($_POST);
        break;
    case 'invoices':
        (new BookingController())->invoices();
        break;
    case 'invoice':
        (new BookingController())->invoice($_GET);
        break;
    case 'mark_paid':
        (new BookingController())->markPaid($_POST);
        break;
    case 'payments':
        (new BookingController())->payments();
        break;

    default:
        http_response_code(404);
        (new HomeController())->render('not_found', ['title' => 'Page introuvable']);
        break;
}
