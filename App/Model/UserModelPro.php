<?php
namespace App\Model;

use Core\Model\Model;

/** Professionnels de la garde d'enfants (table user_pro). */
class UserModelPro extends Model
{
    protected $table = "user_pro";

    protected array $fillable = [
        'nom', 'prenom', 'nom_entreprise', 'role', 'tel_portable', 'tel_fixe', 'email', 'mot_de_passe',
        'description', 'tarif_horaire', 'adresse', 'code_postal', 'ville', 'lat', 'lon',
    ];

    /** Colonnes publiques (jamais le mot de passe). */
    private const PUBLIC_COLUMNS = "id, nom, prenom, nom_entreprise, role, email, tel_portable, tel_fixe,
        description, tarif_horaire, adresse, code_postal, ville, lat, lon";

    /**
     * Professionnels géolocalisés pour la carte, éventuellement filtrés par rôle.
     */
    public function readAllForMap(?string $role = null): array
    {
        $sql = "SELECT " . self::PUBLIC_COLUMNS . " FROM user_pro WHERE lat IS NOT NULL AND lon IS NOT NULL";
        $params = [];
        if ($role !== null) {
            $sql .= " AND role = ?";
            $params[] = $role;
        }
        return $this->db->getData($sql . " ORDER BY id", false, $params);
    }

    public function readPublic(int $id): ?object
    {
        $result = $this->db->getData("SELECT " . self::PUBLIC_COLUMNS . " FROM user_pro WHERE id = ?", true, [$id]);
        return $result ?: null;
    }

    public function countByRole(): array
    {
        $rows = $this->db->getData("SELECT role, COUNT(*) AS total FROM user_pro WHERE lat IS NOT NULL GROUP BY role");
        $counts = [];
        foreach ($rows as $row) {
            $counts[$row->role] = (int) $row->total;
        }
        return $counts;
    }
}
