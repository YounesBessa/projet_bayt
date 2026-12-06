<?php $value = static fn (string $key): string => e($old[$key] ?? ''); ?>
<div class="page page-narrow">
    <a class="back-link" href="index.php?page=dashboard">← Tableau de bord</a>
    <div class="card">
        <h1>Mon compte</h1>
        <p class="muted">Connecté(e) avec <strong><?= e($account->email) ?></strong>
            · <?= e(role_label($account->role)) ?></p>

        <form method="post" action="index.php?page=account" class="form-grid" novalidate>
            <?= csrf_field() ?>
            <label class="field">
                <span>Prénom</span>
                <input type="text" name="prenom" required maxlength="50" value="<?= $value('prenom') ?>">
                <?= field_error($errors, 'prenom') ?>
            </label>
            <label class="field">
                <span>Nom</span>
                <input type="text" name="nom" required maxlength="50" value="<?= $value('nom') ?>">
                <?= field_error($errors, 'nom') ?>
            </label>
            <label class="field">
                <span>Téléphone portable</span>
                <input type="tel" name="tel_portable" required value="<?= e(format_phone($old['tel_portable'] ?? '')) ?>">
                <?= field_error($errors, 'tel_portable') ?>
            </label>
            <label class="field">
                <span>Téléphone fixe <small class="muted">(optionnel)</small></span>
                <input type="tel" name="tel_fixe" value="<?= e(format_phone($old['tel_fixe'] ?? '')) ?>">
                <?= field_error($errors, 'tel_fixe') ?>
            </label>

            <?php if ($isPro) { ?>
                <label class="field">
                    <span>Nom de l'établissement <small class="muted">(crèche)</small></span>
                    <input type="text" name="nom_entreprise" maxlength="50" value="<?= $value('nom_entreprise') ?>">
                    <?= field_error($errors, 'nom_entreprise') ?>
                </label>
                <label class="field">
                    <span>Tarif horaire (€)</span>
                    <input type="number" name="tarif_horaire" min="0.5" max="200" step="0.5" value="<?= $value('tarif_horaire') ?>">
                    <?= field_error($errors, 'tarif_horaire') ?>
                </label>
                <label class="field field-full">
                    <span>Présentation <small class="muted">(affichée sur votre fiche)</small></span>
                    <textarea name="description" rows="5" maxlength="1000"><?= $value('description') ?></textarea>
                    <?= field_error($errors, 'description') ?>
                </label>
            <?php } ?>

            <div class="field-full form-actions">
                <?php if ($isPro) { ?><a href="index.php?page=show">Modifier mon adresse →</a><?php } else { ?><span></span><?php } ?>
                <button type="submit" class="btn">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
