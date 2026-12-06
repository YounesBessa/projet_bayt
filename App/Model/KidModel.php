<?php
namespace App\Model;

use Core\Model\Model;

/** Enfants enregistrés par un parent (table enfants). */
class KidModel extends Model
{
    protected $table = "enfants";

    protected array $fillable = [
        'user_id', 'nom', 'prenom', 'date_naissance', 'prob_medicaux', 'allergies',
        'personne_1', 'tel_1', 'personne_2', 'tel_2',
    ];

    /** Enfants d'un parent : le filtre est fait en SQL, pas dans la vue. */
    public function findByUser(int $userId): array
    {
        return $this->db->getData(
            "SELECT * FROM enfants WHERE user_id = ? ORDER BY date_naissance",
            false,
            [$userId]
        );
    }

    public function findForUser(int $id, int $userId): ?object
    {
        $result = $this->db->getData("SELECT * FROM enfants WHERE id = ? AND user_id = ?", true, [$id, $userId]);
        return $result ?: null;
    }
}
