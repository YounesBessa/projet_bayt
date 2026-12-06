<?php $value = static fn (string $key): string => e($old[$key] ?? ''); ?>
<div class="page page-narrow">
    <a class="back-link" href="index.php?page=all_kid">← Mes enfants</a>
    <div class="card">
        <h1>Ajouter un enfant</h1>
        <p class="muted">Ces informations sont transmises au professionnel qui garde votre enfant.</p>

        <form action="index.php?page=kid" method="post" class="form-grid" novalidate>
            <?= csrf_field() ?>
            <label class="field">
                <span>Prénom</span>
                <input type="text" name="prenom" required maxlength="25" value="<?= $value('prenom') ?>">
                <?= field_error($errors, 'prenom') ?>
            </label>
            <label class="field">
                <span>Nom</span>
                <input type="text" name="nom" required maxlength="25" value="<?= $value('nom') ?>">
                <?= field_error($errors, 'nom') ?>
            </label>
            <label class="field">
                <span>Date de naissance</span>
                <input type="date" name="date_naissance" required max="<?= e(date('Y-m-d')) ?>" value="<?= $value('date_naissance') ?>">
                <?= field_error($errors, 'date_naissance') ?>
            </label>
            <span></span>
            <label class="field">
                <span>Problèmes médicaux <small class="muted">(optionnel)</small></span>
                <textarea name="prob_medicaux" rows="3" maxlength="500" placeholder="Séparez-les par des virgules"><?= $value('prob_medicaux') ?></textarea>
                <?= field_error($errors, 'prob_medicaux') ?>
            </label>
            <label class="field">
                <span>Allergies <small class="muted">(optionnel)</small></span>
                <textarea name="allergies" rows="3" maxlength="500" placeholder="Séparez-les par des virgules"><?= $value('allergies') ?></textarea>
                <?= field_error($errors, 'allergies') ?>
            </label>

            <h2 class="field-full">Personnes à contacter en cas d'urgence</h2>
            <label class="field">
                <span>Personne 1</span>
                <input type="text" name="personne_1" required maxlength="25" value="<?= $value('personne_1') ?>">
                <?= field_error($errors, 'personne_1') ?>
            </label>
            <label class="field">
                <span>Téléphone</span>
                <input type="tel" name="tel_1" required placeholder="06 12 34 56 78" value="<?= $value('tel_1') ?>">
                <?= field_error($errors, 'tel_1') ?>
            </label>
            <label class="field">
                <span>Personne 2 <small class="muted">(optionnel)</small></span>
                <input type="text" name="personne_2" maxlength="25" value="<?= $value('personne_2') ?>">
                <?= field_error($errors, 'personne_2') ?>
            </label>
            <label class="field">
                <span>Téléphone <small class="muted">(optionnel)</small></span>
                <input type="tel" name="tel_2" value="<?= $value('tel_2') ?>">
                <?= field_error($errors, 'tel_2') ?>
            </label>

            <div class="field-full form-actions">
                <span></span>
                <button type="submit" class="btn">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
