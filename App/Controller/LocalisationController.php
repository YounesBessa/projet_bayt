<?php

namespace App\Controller;

use App\Model\UserModelPro;
use Core\Auth;
use Core\Controller\Controller;
use Core\Flash;

class LocalisationController extends Controller
{
    private UserModelPro $proModel;

    public function __construct()
    {
        $this->proModel = new UserModelPro();
    }

    /** Formulaire d'adresse du professionnel connecté. */
    public function show(): void
    {
        $this->requirePro();
        $this->render('localisation', [
            'title' => 'Ma localisation',
            'pro' => $this->proModel->readOne(Auth::id()),
            'leaflet' => true,
            'scripts' => ['localisation.js'],
        ]);
    }

    /**
     * Enregistre l'adresse. Le navigateur a géocodé l'adresse (Nominatim) et envoie lat/lon
     * dans des champs cachés, avec le jeton CSRF.
     */
    public function insert(array $data): void
    {
        $this->requirePro();
        $this->requirePost();

        $address = mb_substr($this->input($data, 'adresse'), 0, 150);
        $zip = $this->input($data, 'code_postal');
        $city = mb_substr($this->input($data, 'ville'), 0, 80);
        $lat = $data['lat'] ?? '';
        $lon = $data['lon'] ?? '';

        if ($address === '' || $city === '' || !preg_match('/^\d{5}$/', $zip)) {
            Flash::add('error', 'Veuillez renseigner une adresse, une ville et un code postal à 5 chiffres.');
        } elseif (!is_numeric($lat) || !is_numeric($lon) || abs((float) $lat) > 90 || abs((float) $lon) > 180) {
            Flash::add('error', "L'adresse n'a pas pu être localisée. Vérifiez-la puis réessayez.");
        } else {
            $this->proModel->updateById(Auth::id(), [
                'adresse' => $address,
                'code_postal' => $zip,
                'ville' => $city,
                'lat' => round((float) $lat, 7),
                'lon' => round((float) $lon, 7),
            ]);
            Flash::add('success', 'Votre adresse est enregistrée : vous apparaissez maintenant sur la carte.');
            $this->redirect('index.php?page=dashboard');
        }
        $this->redirect('index.php?page=show');
    }

    /** JSON des professionnels géolocalisés pour la carte d'accueil (?page=map&role=babysitter). */
    public function showJson(array $query): void
    {
        $role = $query['role'] ?? '';
        $role = in_array($role, Auth::PRO_ROLES, true) ? $role : null;

        $pros = array_map(static fn (object $pro) => [
            'id' => (int) $pro->id,
            'name' => pro_display_name($pro),
            'role' => $pro->role,
            'roleLabel' => role_label($pro->role),
            'city' => $pro->ville,
            'phone' => format_phone($pro->tel_portable),
            'email' => $pro->email,
            'rate' => $pro->tarif_horaire !== null ? (float) $pro->tarif_horaire : null,
            'lat' => (float) $pro->lat,
            'lon' => (float) $pro->lon,
        ], $this->proModel->readAllForMap($role));

        $this->json($pros);
    }
}
