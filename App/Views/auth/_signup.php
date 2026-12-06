<?php
/** @var bool $isPro */
$value = static fn (string $key): string => e($old[$key] ?? '');
?>
<div class="page page-auth">
    <div class="card auth-card auth-card-wide">
        <h1>Inscription <?= $isPro ? 'professionnel' : 'parent' ?></h1>
        <p class="muted">
            <?= $isPro ? 'Apparaissez sur la carte et recevez des demandes de garde.' : 'Trouvez une garde et gérez vos réservations.' ?>
            <a href="index.php?page=<?= $isPro ? 'registration_parent' : 'registration_pro' ?>">
                Je suis <?= $isPro ? 'un parent' : 'un professionnel' ?>
            </a>
        </p>

        <form method="post" action="index.php?page=<?= $isPro ? 'registration_pro' : 'registration_parent' ?>" class="form-grid" novalidate>
            <?= csrf_field() ?>
            <?php if (!empty($errors['global'])) { ?><p class="flash flash-error field-full"><?= e($errors['global']) ?></p><?php } ?>

            <?php if ($isPro) { ?>
                <label class="field">
                    <span>Profession</span>
                    <select name="role" required>
                        <option value="">— Sélection —</option>
                        <?php foreach (\Core\Auth::PRO_ROLES as $role) { ?>
                            <option value="<?= e($role) ?>" <?= ($old['role'] ?? '') === $role ? 'selected' : '' ?>><?= e(role_label($role)) ?></option>
                        <?php } ?>
                    </select>
                    <?= field_error($errors, 'role') ?>
                </label>
                <label class="field">
                    <span>Nom de l'établissement <small class="muted">(crèche)</small></span>
                    <input type="text" name="nom_entreprise" maxlength="50" value="<?= $value('nom_entreprise') ?>">
                    <?= field_error($errors, 'nom_entreprise') ?>
                </label>
            <?php } ?>

            <label class="field">
                <span>Prénom</span>
                <input type="text" name="prenom" required maxlength="50" autocomplete="given-name" value="<?= $value('prenom') ?>">
                <?= field_error($errors, 'prenom') ?>
            </label>
            <label class="field">
                <span>Nom</span>
                <input type="text" name="nom" required maxlength="50" autocomplete="family-name" value="<?= $value('nom') ?>">
                <?= field_error($errors, 'nom') ?>
            </label>
            <label class="field field-full">
                <span>E-mail</span>
                <input type="email" name="email" required maxlength="200" autocomplete="email" value="<?= $value('email') ?>">
                <?= field_error($errors, 'email') ?>
            </label>
            <label class="field">
                <span>Téléphone portable</span>
                <input type="tel" name="tel_portable" required autocomplete="tel" placeholder="06 12 34 56 78" value="<?= $value('tel_portable') ?>">
                <?= field_error($errors, 'tel_portable') ?>
            </label>
            <label class="field">
                <span>Téléphone fixe <small class="muted">(optionnel)</small></span>
                <input type="tel" name="tel_fixe" placeholder="02 35 12 34 56" value="<?= $value('tel_fixe') ?>">
                <?= field_error($errors, 'tel_fixe') ?>
            </label>
            <label class="field">
                <span>Mot de passe <small class="muted">(8 caractères min.)</small></span>
                <input type="password" name="mot_de_passe" required minlength="8" autocomplete="new-password">
                <?= field_error($errors, 'mot_de_passe') ?>
            </label>
            <label class="field">
                <span>Confirmation</span>
                <input type="password" name="password_confirm" required minlength="8" autocomplete="new-password">
                <?= field_error($errors, 'password_confirm') ?>
            </label>
            <div class="field-full form-actions">
                <span class="muted">Déjà inscrit(e) ? <a href="index.php?page=<?= $isPro ? 'login_pro' : 'login_parent' ?>">Connexion</a></span>
                <button type="submit" class="btn">Créer mon compte</button>
            </div>
        </form>
    </div>
</div>
