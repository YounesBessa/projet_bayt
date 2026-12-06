<?php

namespace App\Controller;

use App\Model\BookingModel;
use App\Model\KidModel;
use App\Model\UserModelPro;
use Core\Auth;
use Core\Controller\Controller;

class HomeController extends Controller
{
    public function home(array $query): void
    {
        $role = $query['role'] ?? '';
        $this->render('home', [
            'title' => 'Trouver une garde d\'enfant',
            'role' => in_array($role, Auth::PRO_ROLES, true) ? $role : '',
            'place' => trim((string) ($query['q'] ?? '')),
            'counts' => (new UserModelPro())->countByRole(),
            'leaflet' => true,
            'jquery' => true,
            'scripts' => ['home.js'],
        ]);
    }

    public function about(): void
    {
        $this->render('about', ['title' => 'À propos']);
    }

    public function us(): void
    {
        $this->render('us', ['title' => "L'équipe"]);
    }

    public function sign(): void
    {
        $this->render('sign', ['title' => 'Inscription']);
    }

    public function log(): void
    {
        $this->render('log', ['title' => 'Connexion']);
    }

    public function dash(): void
    {
        $this->requireLogin();
        $bookings = new BookingModel();
        $params = ['title' => 'Tableau de bord', 'isPro' => Auth::isPro()];

        if (Auth::isPro()) {
            $pro = (new UserModelPro())->readOne(Auth::id());
            $done = $bookings->doneForPro(Auth::id());
            $params += [
                'pro' => $pro,
                'pending' => $bookings->pendingForPro(Auth::id()),
                'upcoming' => $bookings->upcomingForPro(Auth::id()),
                'unpaidTotal' => array_sum(array_map(fn ($b) => $b->payee_le ? 0 : (float) $b->montant, $done)),
            ];
        } else {
            $all = $bookings->forParent(Auth::id());
            $upcoming = array_values(array_filter($all, fn ($b) => in_array($b->statut, ['confirmee', 'en_attente'], true) && !$b->terminee && strtotime($b->fin) >= time()));
            $params += [
                'kids' => (new KidModel())->findByUser(Auth::id()),
                'upcoming' => $upcoming,
                'unpaidTotal' => array_sum(array_map(fn ($b) => $b->payee_le ? 0 : (float) $b->montant, $bookings->doneForParent(Auth::id()))),
            ];
        }
        $this->render('dashboard', $params);
    }
}
