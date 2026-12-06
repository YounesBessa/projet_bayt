<?php
namespace App\Model;

use Core\Model\Model;

/**
 * Réservations de garde (table reservations).
 *
 * Statuts : en_attente -> confirmee | refusee | annulee. Une réservation confirmée dont la fin est
 * passée est "terminée" : elle apparaît dans les factures du pro et les paiements du parent.
 */
class BookingModel extends Model
{
    protected $table = "reservations";

    protected array $fillable = ['parent_id', 'pro_id', 'enfant_id', 'debut', 'fin', 'tarif_horaire', 'message', 'statut', 'payee_le'];

    private const SELECT = "SELECT r.*,
            ROUND(TIMESTAMPDIFF(MINUTE, r.debut, r.fin) / 60 * r.tarif_horaire, 2) AS montant,
            (r.statut = 'confirmee' AND r.fin < NOW()) AS terminee,
            e.prenom AS enfant_prenom, e.nom AS enfant_nom, e.date_naissance AS enfant_naissance,
            e.allergies AS enfant_allergies, e.prob_medicaux AS enfant_prob_medicaux,
            p.prenom AS parent_prenom, p.nom AS parent_nom, p.email AS parent_email, p.tel_portable AS parent_tel,
            u.prenom AS pro_prenom, u.nom AS pro_nom, u.nom_entreprise AS pro_entreprise, u.role AS pro_role,
            u.email AS pro_email, u.tel_portable AS pro_tel, u.adresse AS pro_adresse, u.code_postal AS pro_code_postal,
            u.ville AS pro_ville
        FROM reservations r
        JOIN enfants e ON e.id = r.enfant_id
        JOIN user_part p ON p.id = r.parent_id
        JOIN user_pro u ON u.id = r.pro_id";

    public function find(int $id): ?object
    {
        $result = $this->db->getData(self::SELECT . " WHERE r.id = ?", true, [$id]);
        return $result ?: null;
    }

    /** Demandes en attente (à venir) pour un pro. */
    public function pendingForPro(int $proId): array
    {
        return $this->db->getData(self::SELECT . " WHERE r.pro_id = ? AND r.statut = 'en_attente' AND r.debut > NOW() ORDER BY r.debut", false, [$proId]);
    }

    /** Gardes confirmées à venir (ou en cours) pour un pro. */
    public function upcomingForPro(int $proId): array
    {
        return $this->db->getData(self::SELECT . " WHERE r.pro_id = ? AND r.statut = 'confirmee' AND r.fin >= NOW() ORDER BY r.debut", false, [$proId]);
    }

    /** Toutes les réservations d'un parent, les prochaines d'abord. */
    public function forParent(int $parentId): array
    {
        return $this->db->getData(self::SELECT . " WHERE r.parent_id = ? ORDER BY (r.fin < NOW()), CASE WHEN r.fin < NOW() THEN -UNIX_TIMESTAMP(r.debut) ELSE UNIX_TIMESTAMP(r.debut) END", false, [$parentId]);
    }

    /** Gardes terminées d'un pro (base des factures), les plus récentes d'abord. */
    public function doneForPro(int $proId): array
    {
        return $this->db->getData(self::SELECT . " WHERE r.pro_id = ? AND r.statut = 'confirmee' AND r.fin < NOW() ORDER BY r.debut DESC", false, [$proId]);
    }

    /** Gardes terminées d'un parent (base des paiements). */
    public function doneForParent(int $parentId): array
    {
        return $this->db->getData(self::SELECT . " WHERE r.parent_id = ? AND r.statut = 'confirmee' AND r.fin < NOW() ORDER BY r.debut DESC", false, [$parentId]);
    }

    public function setStatus(int $id, string $status): void
    {
        $this->db->postData("UPDATE reservations SET statut = ? WHERE id = ?", [$status, $id]);
    }

    public function markPaid(int $id): void
    {
        $this->db->postData("UPDATE reservations SET payee_le = NOW() WHERE id = ? AND payee_le IS NULL", [$id]);
    }

    /** Vrai si le pro a déjà une garde confirmée qui chevauche ce créneau. */
    public function overlapsConfirmed(int $proId, string $start, string $end, ?int $exceptId = null): bool
    {
        return (bool) $this->db->getData(
            "SELECT id FROM reservations WHERE pro_id = ? AND statut = 'confirmee' AND debut < ? AND fin > ? AND id <> ? LIMIT 1",
            true,
            [$proId, $end, $start, $exceptId ?? 0]
        );
    }
}
