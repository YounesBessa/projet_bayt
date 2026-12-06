<?php use App\Controller\BookingController; ?>
<div class="page">
    <a class="back-link" href="index.php?page=dashboard">← Tableau de bord</a>
    <header class="page-head">
        <div>
            <h1>Mes paiements</h1>
            <p class="muted">Gardes terminées et leur règlement. Le paiement se fait directement auprès du professionnel, qui confirme sa réception.</p>
        </div>
    </header>

    <div class="stats">
        <div class="stat card"><span class="muted">À régler</span><strong><?= e(format_money($unpaid)) ?></strong></div>
        <div class="stat card"><span class="muted">Déjà réglé</span><strong><?= e(format_money($paid)) ?></strong></div>
        <div class="stat card"><span class="muted">Gardes terminées</span><strong><?= count($bookings) ?></strong></div>
    </div>

    <section class="card">
        <?php if (!$bookings) { ?>
            <p class="empty-state">Aucune garde terminée pour le moment.</p>
        <?php } else { ?>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                    <tr><th>Date</th><th>Enfant</th><th>Professionnel</th><th>Durée</th><th class="num">Montant</th><th>Statut</th><th></th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($bookings as $booking) { ?>
                        <tr>
                            <td><?= e(format_date($booking->debut, false)) ?></td>
                            <td><?= e($booking->enfant_prenom) ?></td>
                            <td><?= e($booking->pro_entreprise ?: $booking->pro_prenom . ' ' . $booking->pro_nom) ?></td>
                            <td><?= e(booking_duration($booking->debut, $booking->fin)) ?></td>
                            <td class="num"><?= e(format_money($booking->montant)) ?></td>
                            <td>
                                <?php if ($booking->payee_le) { ?>
                                    <span class="status status-ok">Réglé</span>
                                <?php } else { ?>
                                    <span class="status status-wait">À régler</span>
                                <?php } ?>
                            </td>
                            <td><a href="index.php?page=invoice&amp;id=<?= (int) $booking->id ?>" title="<?= e(BookingController::invoiceNumber($booking)) ?>">Facture</a></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </section>
</div>
