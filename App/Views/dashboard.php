<?php
use Core\Auth;

$user = Auth::user();
$next = $upcoming[0] ?? null;
?>
<div class="page">
    <header class="page-head">
        <div>
            <p class="eyebrow"><?= e($isPro ? role_label($user['role']) : 'Espace parent') ?></p>
            <h1>Bonjour <?= e($user['prenom']) ?> !</h1>
        </div>
        <?php if ($isPro) { ?>
            <a class="btn btn-ghost" href="index.php?page=single&amp;id=<?= (int) $user['id'] ?>">Voir ma fiche publique</a>
        <?php } else { ?>
            <a class="btn" href="index.php">Trouver une garde</a>
        <?php } ?>
    </header>

    <?php if ($isPro && $pro->lat === null) { ?>
        <p class="flash flash-info">Vous n'apparaissez pas encore sur la carte : <a href="index.php?page=show">ajoutez votre adresse</a>.</p>
    <?php } ?>
    <?php if ($isPro && $pro->tarif_horaire === null) { ?>
        <p class="flash flash-info">Indiquez votre tarif horaire dans <a href="index.php?page=account">Mon compte</a> pour recevoir des demandes de garde.</p>
    <?php } ?>
    <?php if (!$isPro && !$kids) { ?>
        <p class="flash flash-info">Ajoutez vos enfants pour pouvoir réserver : <a href="index.php?page=kid">ajouter un enfant</a>.</p>
    <?php } ?>

    <div class="tiles">
        <?php if ($isPro) { ?>
            <a href="index.php?page=bookings" class="tile">
                <span class="tile-icon" aria-hidden="true">📅</span>
                <strong>Planning</strong>
                <span class="tile-meta"><?= count($upcoming) ?> garde<?= count($upcoming) > 1 ? 's' : '' ?> à venir</span>
                <?php if ($pending) { ?><span class="tile-badge"><?= count($pending) ?> demande<?= count($pending) > 1 ? 's' : '' ?></span><?php } ?>
            </a>
            <a href="index.php?page=invoices" class="tile">
                <span class="tile-icon" aria-hidden="true">🧾</span>
                <strong>Mes factures</strong>
                <span class="tile-meta"><?= $unpaidTotal > 0 ? e(format_money($unpaidTotal)) . ' en attente de règlement' : 'Tout est réglé' ?></span>
            </a>
            <a href="index.php?page=show" class="tile">
                <span class="tile-icon" aria-hidden="true">📍</span>
                <strong>Localisation</strong>
                <span class="tile-meta"><?= $pro->ville ? e($pro->adresse . ', ' . $pro->ville) : 'Adresse à renseigner' ?></span>
            </a>
            <a href="index.php?page=account" class="tile">
                <span class="tile-icon" aria-hidden="true">👤</span>
                <strong>Mon compte</strong>
                <span class="tile-meta"><?= $pro->tarif_horaire !== null ? e(format_money($pro->tarif_horaire)) . ' / h' : 'Profil et tarif' ?></span>
            </a>
        <?php } else { ?>
            <a href="index.php?page=all_kid" class="tile">
                <span class="tile-icon" aria-hidden="true">🧒</span>
                <strong>Mes enfants</strong>
                <span class="tile-meta"><?= count($kids) ?> enfant<?= count($kids) > 1 ? 's' : '' ?></span>
            </a>
            <a href="index.php?page=bookings" class="tile">
                <span class="tile-icon" aria-hidden="true">📅</span>
                <strong>Mes réservations</strong>
                <span class="tile-meta"><?= count($upcoming) ?> à venir</span>
            </a>
            <a href="index.php?page=payments" class="tile">
                <span class="tile-icon" aria-hidden="true">💶</span>
                <strong>Mes paiements</strong>
                <span class="tile-meta"><?= $unpaidTotal > 0 ? e(format_money($unpaidTotal)) . ' à régler' : 'Tout est réglé' ?></span>
            </a>
            <a href="index.php?page=account" class="tile">
                <span class="tile-icon" aria-hidden="true">👤</span>
                <strong>Mon compte</strong>
                <span class="tile-meta">Coordonnées</span>
            </a>
        <?php } ?>
    </div>

    <section class="card">
        <div class="section-head">
            <h2><?= $isPro ? 'Prochaines gardes' : 'Mes prochaines gardes' ?></h2>
            <a href="index.php?page=bookings">Tout voir →</a>
        </div>
        <?php if (!$upcoming) { ?>
            <p class="empty-state"><?= $isPro ? 'Aucune garde confirmée pour le moment.' : 'Aucune garde prévue. Trouvez un professionnel sur la carte !' ?></p>
        <?php } else { ?>
            <ul class="booking-list">
                <?php foreach (array_slice($upcoming, 0, 4) as $booking) { ?>
                    <li class="booking-row">
                        <span class="booking-date">
                            <strong><?= e(format_date($booking->debut)) ?></strong>
                            <?= e(format_time($booking->debut) . ' – ' . format_time($booking->fin)) ?>
                        </span>
                        <span class="booking-who">
                            <?php if ($isPro) { ?>
                                <?= e($booking->enfant_prenom) ?> <span class="muted">· famille <?= e($booking->parent_nom) ?></span>
                            <?php } else { ?>
                                <?= e($booking->enfant_prenom) ?> <span class="muted">avec <?= e($booking->pro_entreprise ?: $booking->pro_prenom . ' ' . $booking->pro_nom) ?></span>
                            <?php } ?>
                        </span>
                        <?= booking_status_badge($booking) ?>
                    </li>
                <?php } ?>
            </ul>
        <?php } ?>
    </section>
</div>
