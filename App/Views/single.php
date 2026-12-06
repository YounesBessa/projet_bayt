<?php
use Core\Auth;

$name = pro_display_name($pro);
$address = trim(implode(', ', array_filter([$pro->adresse, trim(($pro->code_postal ?? '') . ' ' . ($pro->ville ?? ''))])));
?>
<div class="page page-narrow">
    <a class="back-link" href="index.php#resultats">← Retour à la carte</a>

    <article class="profile card">
        <header class="profile-head">
            <span class="avatar avatar-lg avatar-<?= e($pro->role) ?>" aria-hidden="true"><?= e(initials($name)) ?></span>
            <div>
                <span class="badge badge-<?= e($pro->role) ?>"><?= e(role_label($pro->role)) ?></span>
                <h1><?= e($name) ?></h1>
                <?php if ($pro->nom_entreprise) { ?>
                    <p class="muted">Direction : <?= e($pro->prenom . ' ' . $pro->nom) ?></p>
                <?php } ?>
            </div>
            <?php if ($pro->tarif_horaire !== null) { ?>
                <p class="profile-rate"><strong><?= e(format_money($pro->tarif_horaire)) ?></strong><span>/ heure</span></p>
            <?php } ?>
        </header>

        <?php if ($pro->description) { ?>
            <p class="profile-description"><?= nl2br(e($pro->description)) ?></p>
        <?php } ?>

        <div class="profile-grid">
            <dl class="contact-list">
                <div>
                    <dt>Adresse</dt>
                    <dd>
                        <?php if ($address) { ?>
                            <a href="https://www.openstreetmap.org/?mlat=<?= e($pro->lat) ?>&amp;mlon=<?= e($pro->lon) ?>#map=17/<?= e($pro->lat) ?>/<?= e($pro->lon) ?>"
                               target="_blank" rel="noopener"><?= e($address) ?></a>
                        <?php } else { ?>
                            <span class="muted">Non renseignée</span>
                        <?php } ?>
                    </dd>
                </div>
                <div>
                    <dt>E-mail</dt>
                    <dd><a href="mailto:<?= e($pro->email) ?>"><?= e($pro->email) ?></a></dd>
                </div>
                <div>
                    <dt>Téléphone</dt>
                    <dd>
                        <?php foreach (array_filter([$pro->tel_portable, $pro->tel_fixe]) as $phone) { ?>
                            <a href="tel:<?= e($phone) ?>"><?= e(format_phone($phone)) ?></a><br>
                        <?php } ?>
                    </dd>
                </div>
            </dl>
            <?php if ($pro->lat !== null) { ?>
                <div id="single-map" class="mini-map" data-lat="<?= e($pro->lat) ?>" data-lon="<?= e($pro->lon) ?>"
                     data-role="<?= e($pro->role) ?>" aria-label="Localisation sur la carte"></div>
            <?php } ?>
        </div>
    </article>

    <section class="card" id="reserver">
        <h2>Demander une garde</h2>
        <?php if (Auth::isParent()) { ?>
            <?php if (!$kids) { ?>
                <p class="empty-state">Ajoutez d'abord un enfant à votre compte pour pouvoir réserver.
                    <a class="btn btn-small" href="index.php?page=kid">Ajouter un enfant</a></p>
            <?php } elseif ($pro->tarif_horaire === null) { ?>
                <p class="empty-state">Ce professionnel n'a pas encore indiqué de tarif : contactez-le par téléphone ou par e-mail.</p>
            <?php } else { ?>
                <form method="post" action="index.php?page=book" class="form-grid booking-form" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="pro_id" value="<?= (int) $pro->id ?>">
                    <?php if (!empty($errors)) { ?>
                        <p class="flash flash-error"><?= e(implode(' ', $errors)) ?></p>
                    <?php } ?>
                    <label class="field">
                        <span>Enfant</span>
                        <select name="enfant_id" required>
                            <?php foreach ($kids as $kid) { ?>
                                <option value="<?= (int) $kid->id ?>" <?= (int) ($old['enfant_id'] ?? 0) === (int) $kid->id ? 'selected' : '' ?>>
                                    <?= e($kid->prenom . ' (' . child_age($kid->date_naissance) . ')') ?>
                                </option>
                            <?php } ?>
                        </select>
                    </label>
                    <label class="field">
                        <span>Date</span>
                        <input type="date" name="date" required min="<?= e(date('Y-m-d')) ?>"
                               value="<?= e($old['date'] ?? date('Y-m-d', strtotime('+1 day'))) ?>">
                    </label>
                    <label class="field">
                        <span>De</span>
                        <input type="time" name="heure_debut" required step="900" value="<?= e($old['heure_debut'] ?? '18:00') ?>">
                    </label>
                    <label class="field">
                        <span>À</span>
                        <input type="time" name="heure_fin" required step="900" value="<?= e($old['heure_fin'] ?? '21:00') ?>">
                    </label>
                    <label class="field field-full">
                        <span>Message <small class="muted">(optionnel)</small></span>
                        <textarea name="message" rows="3" maxlength="500"
                                  placeholder="Habitudes, coucher, repas…"><?= e($old['message'] ?? '') ?></textarea>
                    </label>
                    <div class="field-full form-actions">
                        <p class="muted">Tarif : <?= e(format_money($pro->tarif_horaire)) ?> / heure. Le professionnel confirme ou refuse votre demande.</p>
                        <button type="submit" class="btn">Envoyer la demande</button>
                    </div>
                </form>
            <?php } ?>
        <?php } elseif (Auth::isPro()) { ?>
            <p class="empty-state">Les réservations sont faites par les parents depuis leur compte.</p>
        <?php } else { ?>
            <p class="empty-state">
                Connectez-vous avec un compte parent pour réserver une garde.
                <a class="btn btn-small" href="index.php?page=login_parent">Connexion parent</a>
                <a class="btn btn-small btn-ghost" href="index.php?page=registration_parent">Créer un compte</a>
            </p>
        <?php } ?>
    </section>
</div>
