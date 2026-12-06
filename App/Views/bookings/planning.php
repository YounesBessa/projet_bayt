<?php
$actionForm = static function (object $booking, string $action, string $label, string $class): string {
    return '<form method="post" action="index.php?page=booking_status" class="inline-form">' . csrf_field()
        . '<input type="hidden" name="id" value="' . (int) $booking->id . '">'
        . '<input type="hidden" name="action" value="' . e($action) . '">'
        . '<button type="submit" class="btn btn-small ' . e($class) . '">' . e($label) . '</button></form>';
};
?>
<div class="page">
    <a class="back-link" href="index.php?page=dashboard">← Tableau de bord</a>
    <header class="page-head">
        <h1>Planning</h1>
    </header>

    <section class="card">
        <h2>Demandes en attente <span class="count"><?= count($pending) ?></span></h2>
        <?php if (!$pending) { ?>
            <p class="empty-state">Aucune nouvelle demande.</p>
        <?php } else { ?>
            <ul class="booking-list">
                <?php foreach ($pending as $booking) { ?>
                    <li class="booking-row booking-row-wide">
                        <span class="booking-date">
                            <strong><?= e(format_date($booking->debut)) ?></strong>
                            <?= e(format_time($booking->debut) . ' – ' . format_time($booking->fin)) ?>
                            · <?= e(booking_duration($booking->debut, $booking->fin)) ?>
                        </span>
                        <span class="booking-who">
                            <?= e($booking->enfant_prenom) ?> (<?= e(child_age($booking->enfant_naissance)) ?>)
                            <span class="muted">· <?= e($booking->parent_prenom . ' ' . $booking->parent_nom) ?>
                                · <a href="tel:<?= e($booking->parent_tel) ?>"><?= e(format_phone($booking->parent_tel)) ?></a></span>
                            <?php if ($booking->message) { ?><q class="booking-message"><?= e($booking->message) ?></q><?php } ?>
                        </span>
                        <span class="booking-amount"><?= e(format_money($booking->montant)) ?></span>
                        <span class="booking-actions">
                            <?= $actionForm($booking, 'accept', 'Accepter', '') ?>
                            <?= $actionForm($booking, 'refuse', 'Refuser', 'btn-ghost') ?>
                        </span>
                    </li>
                <?php } ?>
            </ul>
        <?php } ?>
    </section>

    <section class="card">
        <h2>Gardes confirmées à venir</h2>
        <?php if (!$byDay) { ?>
            <p class="empty-state">Aucune garde confirmée à venir.</p>
        <?php } ?>
        <?php foreach ($byDay as $day => $bookings) { ?>
            <h3 class="day-title"><?= e(ucfirst(format_date($day))) ?></h3>
            <ul class="booking-list">
                <?php foreach ($bookings as $booking) { ?>
                    <li class="booking-row booking-row-wide">
                        <span class="booking-date"><strong><?= e(format_time($booking->debut) . ' – ' . format_time($booking->fin)) ?></strong></span>
                        <span class="booking-who">
                            <?= e($booking->enfant_prenom . ' ' . $booking->enfant_nom) ?> (<?= e(child_age($booking->enfant_naissance)) ?>)
                            <span class="muted">· <?= e($booking->parent_prenom . ' ' . $booking->parent_nom) ?>
                                · <a href="tel:<?= e($booking->parent_tel) ?>"><?= e(format_phone($booking->parent_tel)) ?></a></span>
                            <?php if ($booking->enfant_allergies) { ?>
                                <span class="warning-note">Allergies : <?= e($booking->enfant_allergies) ?></span>
                            <?php } ?>
                        </span>
                        <span class="booking-amount"><?= e(format_money($booking->montant)) ?></span>
                        <?= booking_status_badge($booking) ?>
                    </li>
                <?php } ?>
            </ul>
        <?php } ?>
    </section>
</div>
