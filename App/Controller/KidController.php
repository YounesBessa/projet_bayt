<?php

namespace App\Controller;

use App\Model\KidModel;
use Core\Auth;
use Core\Controller\Controller;
use Core\Flash;

class KidController extends Controller
{
    private KidModel $kidModel;

    public function __construct()
    {
        $this->kidModel = new KidModel();
        $this->requireParent(); // pages réservées aux parents connectés
    }

    public function addKid(array $data): void
    {
        $errors = [];
        $kid = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            foreach (['nom', 'prenom', 'date_naissance', 'prob_medicaux', 'allergies', 'personne_1', 'tel_1', 'personne_2', 'tel_2'] as $field) {
                $kid[$field] = $this->input($data, $field);
            }

            $errors = $this->validationText($errors, $kid['nom'], 'nom', 2, 25);
            $errors = $this->validationText($errors, $kid['prenom'], 'prenom', 2, 25);

            $birth = \DateTimeImmutable::createFromFormat('!Y-m-d', $kid['date_naissance']);
            if (!$birth || $birth->format('Y-m-d') !== $kid['date_naissance']) {
                $errors['date_naissance'] = 'Veuillez renseigner une date de naissance.';
            } elseif ($birth > new \DateTimeImmutable('today') || $birth < new \DateTimeImmutable('-18 years')) {
                $errors['date_naissance'] = 'La date de naissance doit être passée et correspondre à un mineur.';
            }

            foreach (['prob_medicaux', 'allergies'] as $field) {
                if (mb_strlen($kid[$field]) > 500) {
                    $errors[$field] = 'Maximum 500 caractères.';
                }
            }

            $errors = $this->validationText($errors, $kid['personne_1'], 'personne_1', 2, 25);
            $phone1 = normalize_phone($kid['tel_1']);
            $phone1 === null ? $errors['tel_1'] = 'Veuillez renseigner un numéro à 10 chiffres.' : $kid['tel_1'] = $phone1;

            if ($kid['personne_2'] !== '' || $kid['tel_2'] !== '') {
                $errors = $this->validationText($errors, $kid['personne_2'], 'personne_2', 2, 25);
                $phone2 = normalize_phone($kid['tel_2']);
                $phone2 === null ? $errors['tel_2'] = 'Veuillez renseigner un numéro à 10 chiffres.' : $kid['tel_2'] = $phone2;
            }

            if (!$errors) {
                $kid['user_id'] = Auth::id();
                $this->kidModel->create($kid);
                Flash::add('success', $kid['prenom'] . ' a bien été ajouté(e).');
                $this->redirect('index.php?page=all_kid');
            }
        }

        $this->render('kid', ['title' => 'Ajouter un enfant', 'errors' => $errors, 'old' => $kid]);
    }

    public function getAllKid(): void
    {
        $this->render('allKids', [
            'title' => 'Mes enfants',
            'kids' => $this->kidModel->findByUser(Auth::id()),
        ]);
    }
}
