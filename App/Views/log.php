<div class="page page-auth">
    <h1 class="center">Connexion</h1>
    <p class="muted center">Vous êtes :</p>
    <div class="choice-grid">
        <a class="choice card" href="index.php?page=login_parent">
            <span class="choice-icon" aria-hidden="true">👪</span>
            <strong>Parent</strong>
            <span class="muted">Réservez une garde, suivez vos paiements.</span>
        </a>
        <a class="choice card" href="index.php?page=login_pro">
            <span class="choice-icon" aria-hidden="true">🧸</span>
            <strong>Professionnel</strong>
            <span class="muted">Crèche, assistant(e) maternel(le), baby-sitter.</span>
        </a>
    </div>

    <?php if (is_demo()) { ?>
        <div class="card demo-accounts">
            <h2>Comptes de démonstration</h2>
            <ul>
                <?php foreach (demo_accounts() as $type => $account) { ?>
                    <li>
                        <strong><?= e($account['label']) ?></strong><br>
                        <code><?= e($account['email']) ?></code> / <code><?= e($account['password']) ?></code>
                        <a class="btn btn-small" href="index.php?page=login_<?= e($type) ?>">Se connecter</a>
                    </li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>
</div>
