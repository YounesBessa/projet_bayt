<?php
namespace App\Model;

use Core\Model\Model;

/**
 * @method ReadAll() | Récupère tous les utilisateurs
 * @method ReadOne(int $id) | Retourne un utilisateur en fonction de son id
 * @method delete(int $id) | Supprime un utilisateur en fonction de son id
 * @method create($data) | Enregistre un utilisateur dans la BDD
 * @method getIdByMail(string $string) | Récupère l'id d'un utilisateur en fonction de son email
 */
class LocalisationModel extends Model{

    /**
     * Nom de la table
     *
     * @var string
     */
    protected $table = "user_pro";

    /**
     * Professionnels géolocalisés, sans les données sensibles (mot de passe...)
     *
     * @return array
     */
    public function readAllForMap(): array
    {
        return $this->db->getData("SELECT id, nom, prenom, nom_entreprise, role, email, tel_portable, tel_fixe, lat, lon FROM $this->table WHERE lat IS NOT NULL AND lon IS NOT NULL");
    }
}
