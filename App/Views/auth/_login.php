<?php
/** @var string $type "parent" ou "pro" */
$demo = is_demo() ? demo_accounts()[$type] : null;
?>
<div class="page page-auth">
    <div class="card auth-card">
        <h1>Connexion <?= $type === 'pro' ? 'professionnel' : 'parent' ?></h1>
        <p class="muted">
            <?= $type === 'pro' ? 'Crèche, assistant(e) maternel(le) ou baby-sitter.' : 'Vous cherchez une garde ?' ?>
            <a href="index.php?page=<?= $type === 'pro' ? 'login_parent' : 'login_pro' ?>">
                Je suis <?= $type === 'pro' ? 'un parent' : 'un professionnel' ?>
            </a>
        </p>

        <?php if ($demo) { ?>
            <p class="demo-hint">Compte de démo pré-rempli : <strong><?= e($demo['email']) ?></strong> / <strong><?= e($demo['password']) ?></strong></p>
        <?php } ?>

        <form method="post" action="index.php?page=login_<?= e($type) ?>" class="form-stack">
            <?= csrf_field() ?>
            <?php if (!empty($errors['login'])) { ?><p class="flash flash-error"><?= e($errors['login']) ?></p><?php } ?>
            <label class="field">
                <span>E-mail</span>
                <input type="email" name="email" required autocomplete="username"
                       value="<?= e($email !== '' ? $email : ($demo['email'] ?? '')) ?>">
            </label>
            <label class="field">
                <span>Mot de passe</span>
                <input type="password" name="mot_de_passe" required autocomplete="current-password"
                       value="<?= e($demo['password'] ?? '') ?>">
            </label>
            <button type="submit" class="btn btn-block">Se connecter</button>
        </form>
        <p class="muted center">Pas encore de compte ?
            <a href="index.php?page=registration_<?= e($type) ?>">Inscrivez-vous</a></p>
    </div>
</div>
