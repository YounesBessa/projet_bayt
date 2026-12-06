<?php
use App\Controller\BookingController;

$months = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
?>
<div class="page">
    <a class="back-link" href="index.php?page=dashboard">← Tableau de bord</a>
    <header class="page-head">
        <div>
            <h1>Mes factures</h1>
            <p class="muted">Une facture par garde terminée. Indiquez quand la famille vous a réglé (espèces, virement, CESU…).</p>
        </div>
    </header>

    <?php if (!$byMonth) { ?>
        <div class="card empty-state">Aucune garde terminée pour le moment : vos factures apparaîtront ici.</div>
    <?php } ?>

    <?php foreach ($byMonth as $month => $bookings) {
        $total = array_sum(array_map(fn ($b) => (float) $b->montant, $bookings));
        $unpaid = array_sum(array_map(fn ($b) => $b->payee_le ? 0 : (float) $b->montant, $bookings)); ?>
        <section class="card">
            <div class="section-head">
                <h2><?= e(ucfirst($months[(int) substr($month, 5, 2) - 1]) . ' ' . substr($month, 0, 4)) ?></h2>
                <p class="month-total">
                    <strong><?= e(format_money($total)) ?></strong>
                    <?php if ($unpaid > 0) { ?><span class="status status-wait"><?= e(format_money($unpaid)) ?> à encaisser</span><?php } ?>
                </p>
            </div>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                    <tr><th>N°</th><th>Date</th><th>Enfant / famille</th><th>Durée</th><th class="num">Montant</th><th>Règlement</th><th></th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($bookings as $booking) { ?>
                        <tr>
                            <td><code><?= e(BookingController::invoiceNumber($booking)) ?></code></td>
                            <td><?= e(format_date($booking->debut, false)) ?></td>
                            <td><?= e($booking->enfant_prenom) ?> <span class="muted">· <?= e($booking->parent_nom) ?></span></td>
                            <td><?= e(booking_duration($booking->debut, $booking->fin)) ?></td>
                            <td class="num"><?= e(format_money($booking->montant)) ?></td>
                            <td>
                                <?php if ($booking->payee_le) { ?>
                                    <span class="status status-ok">Réglée le <?= e((new DateTimeImmutable($booking->payee_le))->format('d/m')) ?></span>
                                <?php } else { ?>
                                    <form method="post" action="index.php?page=mark_paid" class="inline-form">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= (int) $booking->id ?>">
                                        <button type="submit" class="btn btn-small btn-ghost">Marquer réglée</button>
                                    </form>
                                <?php } ?>
                            </td>
                            <td><a href="index.php?page=invoice&amp;id=<?= (int) $booking->id ?>">Voir</a></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php } ?>
</div>
