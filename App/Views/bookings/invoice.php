<?php use Core\Auth; ?>
<div class="page page-narrow">
    <a class="back-link no-print" href="index.php?page=<?= Auth::isPro() ? 'invoices' : 'payments' ?>">← Retour</a>
    <article class="card invoice">
        <header class="invoice-head">
            <div>
                <p class="eyebrow">Facture</p>
                <h1><?= e($number) ?></h1>
                <p class="muted">Émise le <?= e(format_date($booking->fin, false)) ?></p>
            </div>
            <?= $booking->payee_le
                ? '<span class="status status-ok">Réglée le ' . e(format_date($booking->payee_le, false)) . '</span>'
                : '<span class="status status-wait">À régler</span>' ?>
        </header>

        <div class="invoice-parties">
            <div>
                <h2>Prestataire</h2>
                <p><strong><?= e($booking->pro_entreprise ?: $booking->pro_prenom . ' ' . $booking->pro_nom) ?></strong><br>
                    <?= e(role_label($booking->pro_role)) ?><br>
                    <?php if ($booking->pro_adresse) { ?><?= e($booking->pro_adresse) ?><br><?= e($booking->pro_code_postal . ' ' . $booking->pro_ville) ?><br><?php } ?>
                    <?= e($booking->pro_email) ?></p>
            </div>
            <div>
                <h2>Client</h2>
                <p><strong><?= e($booking->parent_prenom . ' ' . $booking->parent_nom) ?></strong><br>
                    <?= e($booking->parent_email) ?><br>
                    <?= e(format_phone($booking->parent_tel)) ?></p>
            </div>
        </div>

        <table class="table">
            <thead><tr><th>Prestation</th><th class="num">Durée</th><th class="num">Tarif</th><th class="num">Montant</th></tr></thead>
            <tbody>
            <tr>
                <td>Garde de <?= e($booking->enfant_prenom) ?>, <?= e(format_date($booking->debut)) ?>,
                    <?= e(format_time($booking->debut) . ' – ' . format_time($booking->fin)) ?></td>
                <td class="num"><?= e(booking_duration($booking->debut, $booking->fin)) ?></td>
                <td class="num"><?= e(format_money($booking->tarif_horaire)) ?> / h</td>
                <td class="num"><?= e(format_money($booking->montant)) ?></td>
            </tr>
            </tbody>
            <tfoot><tr><th colspan="3">Total TTC</th><th class="num"><?= e(format_money($booking->montant)) ?></th></tr></tfoot>
        </table>
        <p class="muted small">Document généré par BAYT (projet étudiant) : sans valeur fiscale.</p>
        <p class="no-print"><button type="button" class="btn btn-ghost" onclick="window.print()">Imprimer</button></p>
    </article>
</div>
