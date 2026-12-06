<?php

namespace App\Controller;

use App\Model\BookingModel;
use App\Model\KidModel;
use App\Model\UserModelPro;
use Core\Auth;
use Core\Controller\Controller;
use Core\Flash;
use Core\Mailer;

/**
 * Réservations de garde : demande (parent), acceptation/refus (pro), annulation (parent),
 * planning, factures (pro) et paiements (parent).
 */
class BookingController extends Controller
{
    private BookingModel $bookings;

    public function __construct()
    {
        $this->bookings = new BookingModel();
    }

    /** Demande de garde envoyée depuis la fiche d'un professionnel. */
    public function create(array $data): void
    {
        $this->requireParent();
        $this->requirePost();

        $proId = (int) ($data['pro_id'] ?? 0);
        $pro = (new UserModelPro())->readPublic($proId);
        if ($pro === null) {
            $this->notFound();
        }

        $old = [
            'enfant_id' => (int) ($data['enfant_id'] ?? 0),
            'date' => $this->input($data, 'date'),
            'heure_debut' => $this->input($data, 'heure_debut'),
            'heure_fin' => $this->input($data, 'heure_fin'),
            'message' => $this->input($data, 'message'),
        ];
        $errors = [];

        $kid = (new KidModel())->findForUser($old['enfant_id'], Auth::id());
        if ($kid === null) {
            $errors['enfant_id'] = 'Choisissez un de vos enfants.';
        }
        $start = \DateTimeImmutable::createFromFormat('!Y-m-d H:i', $old['date'] . ' ' . $old['heure_debut']);
        $end = \DateTimeImmutable::createFromFormat('!Y-m-d H:i', $old['date'] . ' ' . $old['heure_fin']);
        if (!$start || !$end) {
            $errors['date'] = 'Indiquez une date, une heure de début et une heure de fin.';
        } elseif ($start <= new \DateTimeImmutable()) {
            $errors['date'] = 'La garde doit commencer dans le futur.';
        } elseif ($start > new \DateTimeImmutable('+6 months')) {
            $errors['date'] = 'Les réservations sont ouvertes sur les 6 prochains mois.';
        } elseif ($end <= $start) {
            $errors['date'] = "L'heure de fin doit être après l'heure de début.";
        } elseif ($end->getTimestamp() - $start->getTimestamp() > 12 * 3600) {
            $errors['date'] = 'Une garde dure 12 heures maximum.';
        }
        if (mb_strlen($old['message']) > 500) {
            $errors['message'] = 'Maximum 500 caractères.';
        }
        if ($pro->tarif_horaire === null) {
            $errors['date'] = "Ce professionnel n'a pas encore indiqué de tarif : contactez-le directement.";
        }

        if ($errors) {
            $_SESSION['_old_booking'] = $old;
            $_SESSION['_booking_errors'] = $errors;
            $this->redirect('index.php?page=single&id=' . $proId . '#reserver');
        }

        $this->bookings->create([
            'parent_id' => Auth::id(),
            'pro_id' => $proId,
            'enfant_id' => $kid->id,
            'debut' => $start->format('Y-m-d H:i:s'),
            'fin' => $end->format('Y-m-d H:i:s'),
            'tarif_horaire' => $pro->tarif_horaire,
            'message' => $old['message'],
            'statut' => 'en_attente',
        ]);

        $sent = Mailer::send(
            $pro->email,
            'Nouvelle demande de garde',
            sprintf(
                "Bonjour %s,\n\n%s %s vous demande une garde pour %s le %s de %s à %s.\n\nRépondez depuis votre planning BAYT.",
                $pro->prenom,
                Auth::user()['prenom'],
                Auth::user()['nom'],
                $kid->prenom,
                format_date($start->format('Y-m-d')),
                format_time($start->format('H:i')),
                format_time($end->format('H:i'))
            )
        );
        Flash::add('success', 'Demande envoyée à ' . pro_display_name($pro) . '. Vous serez prévenu(e) de sa réponse.'
            . ($sent ? '' : ' (Envoi d\'e-mails désactivé' . (is_demo() ? ' en démo' : '') . '.)'));
        $this->redirect('index.php?page=bookings');
    }

    /** Planning du pro (demandes + gardes à venir) ou réservations du parent. */
    public function planning(): void
    {
        $this->requireLogin();
        if (Auth::isPro()) {
            $byDay = [];
            foreach ($this->bookings->upcomingForPro(Auth::id()) as $booking) {
                $byDay[substr($booking->debut, 0, 10)][] = $booking;
            }
            $this->render('bookings/planning', [
                'title' => 'Planning',
                'pending' => $this->bookings->pendingForPro(Auth::id()),
                'byDay' => $byDay,
            ]);
            return;
        }
        $this->render('bookings/parent', [
            'title' => 'Mes réservations',
            'bookings' => $this->bookings->forParent(Auth::id()),
        ]);
    }

    /** Accepter / refuser (pro) ou annuler (parent). */
    public function updateStatus(array $data): void
    {
        $this->requireLogin();
        $this->requirePost();
        $booking = $this->bookings->find((int) ($data['id'] ?? 0));
        $action = $data['action'] ?? '';
        $future = $booking && strtotime($booking->debut) > time();

        if ($booking && Auth::isPro() && (int) $booking->pro_id === Auth::id() && $booking->statut === 'en_attente' && $future
            && in_array($action, ['accept', 'refuse'], true)) {
            if ($action === 'accept' && $this->bookings->overlapsConfirmed((int) $booking->pro_id, $booking->debut, $booking->fin, (int) $booking->id)) {
                Flash::add('error', 'Ce créneau chevauche une garde déjà confirmée.');
                $this->redirect('index.php?page=bookings');
            }
            $status = $action === 'accept' ? 'confirmee' : 'refusee';
            $this->bookings->setStatus((int) $booking->id, $status);
            Mailer::send($booking->parent_email, 'Votre demande de garde', sprintf(
                "Bonjour %s,\n\nVotre demande de garde pour %s le %s a été %s.",
                $booking->parent_prenom,
                $booking->enfant_prenom,
                format_date($booking->debut),
                $status === 'confirmee' ? 'acceptée' : 'refusée'
            ));
            Flash::add('success', $status === 'confirmee' ? 'Garde confirmée et ajoutée à votre planning.' : 'Demande refusée.');
            $this->redirect('index.php?page=bookings');
        }

        if ($booking && Auth::isParent() && (int) $booking->parent_id === Auth::id() && $action === 'cancel' && $future
            && in_array($booking->statut, ['en_attente', 'confirmee'], true)) {
            $this->bookings->setStatus((int) $booking->id, 'annulee');
            Mailer::send($booking->pro_email, 'Garde annulée', sprintf(
                "Bonjour %s,\n\n%s %s a annulé la garde de %s prévue le %s.",
                $booking->pro_prenom,
                $booking->parent_prenom,
                $booking->parent_nom,
                $booking->enfant_prenom,
                format_date($booking->debut)
            ));
            Flash::add('success', 'Réservation annulée.');
            $this->redirect('index.php?page=bookings');
        }

        Flash::add('error', 'Action impossible sur cette réservation.');
        $this->redirect('index.php?page=bookings');
    }

    /** Factures du professionnel : gardes terminées, regroupées par mois. */
    public function invoices(): void
    {
        $this->requirePro();
        $byMonth = [];
        foreach ($this->bookings->doneForPro(Auth::id()) as $booking) {
            $byMonth[substr($booking->debut, 0, 7)][] = $booking;
        }
        $this->render('bookings/invoices', ['title' => 'Mes factures', 'byMonth' => $byMonth]);
    }

    /** Le pro indique qu'une garde terminée a été réglée (espèces, virement, CESU...). */
    public function markPaid(array $data): void
    {
        $this->requirePro();
        $this->requirePost();
        $booking = $this->bookings->find((int) ($data['id'] ?? 0));
        if ($booking && (int) $booking->pro_id === Auth::id() && $booking->terminee && !$booking->payee_le) {
            $this->bookings->markPaid((int) $booking->id);
            Flash::add('success', 'Facture ' . self::invoiceNumber($booking) . ' marquée comme réglée.');
        } else {
            Flash::add('error', 'Action impossible sur cette facture.');
        }
        $this->redirect('index.php?page=invoices');
    }

    /** Paiements du parent : gardes terminées, réglées ou à régler. */
    public function payments(): void
    {
        $this->requireParent();
        $done = $this->bookings->doneForParent(Auth::id());
        $this->render('bookings/payments', [
            'title' => 'Mes paiements',
            'bookings' => $done,
            'unpaid' => array_sum(array_map(fn ($b) => $b->payee_le ? 0 : (float) $b->montant, $done)),
            'paid' => array_sum(array_map(fn ($b) => $b->payee_le ? (float) $b->montant : 0, $done)),
        ]);
    }

    /** Facture imprimable d'une garde terminée (visible par le pro et le parent concernés). */
    public function invoice(array $query): void
    {
        $this->requireLogin();
        $booking = $this->bookings->find((int) ($query['id'] ?? 0));
        $allowed = $booking && $booking->terminee && (
            (Auth::isPro() && (int) $booking->pro_id === Auth::id())
            || (Auth::isParent() && (int) $booking->parent_id === Auth::id())
        );
        if (!$allowed) {
            $this->notFound();
        }
        $this->render('bookings/invoice', [
            'title' => 'Facture ' . self::invoiceNumber($booking),
            'booking' => $booking,
            'number' => self::invoiceNumber($booking),
        ]);
    }

    public static function invoiceNumber(object $booking): string
    {
        return sprintf('F-%s-%05d', substr($booking->debut, 0, 4), $booking->id);
    }
}
