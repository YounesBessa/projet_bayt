<div class="page">
    <a class="back-link" href="index.php?page=dashboard">← Tableau de bord</a>
    <header class="page-head">
        <h1>Mes réservations</h1>
        <a class="btn" href="index.php">Nouvelle réservation</a>
    </header>

    <section class="card">
        <?php if (!$bookings) { ?>
            <p class="empty-state">Aucune réservation. Trouvez un professionnel sur la carte puis demandez une garde depuis sa fiche.</p>
        <?php } else { ?>
            <ul class="booking-list">
                <?php foreach ($bookings as $booking) {
                    $cancellable = in_array($booking->statut, ['en_attente', 'confirmee'], true) && strtotime($booking->debut) > time(); ?>
                    <li class="booking-row booking-row-wide">
                        <span class="booking-date">
                            <strong><?= e(format_date($booking->debut)) ?></strong>
                            <?= e(format_time($booking->debut) . ' – ' . format_time($booking->fin)) ?>
                        </span>
                        <span class="booking-who">
                            <?= e($booking->enfant_prenom) ?>
                            <span class="muted">avec</span>
                            <a href="index.php?page=single&amp;id=<?= (int) $booking->pro_id ?>"><?= e($booking->pro_entreprise ?: $booking->pro_prenom . ' ' . $booking->pro_nom) ?></a>
                            <span class="muted">· <?= e(role_label($booking->pro_role)) ?></span>
                        </span>
                        <span class="booking-amount"><?= e(format_money($booking->montant)) ?></span>
                        <span class="booking-actions">
                            <?= booking_status_badge($booking) ?>
                            <?php if ($cancellable) { ?>
                                <form method="post" action="index.php?page=booking_status" class="inline-form"
                                      onsubmit="return confirm('Annuler cette réservation ?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $booking->id ?>">
                                    <input type="hidden" name="action" value="cancel">
                                    <button type="submit" class="btn btn-small btn-ghost">Annuler</button>
                                </form>
                            <?php } ?>
                        </span>
                    </li>
                <?php } ?>
            </ul>
        <?php } ?>
    </section>
</div>
