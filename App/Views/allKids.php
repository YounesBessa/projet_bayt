<div class="page">
    <a class="back-link" href="index.php?page=dashboard">← Tableau de bord</a>
    <header class="page-head">
        <h1>Mes enfants</h1>
        <a class="btn" href="index.php?page=kid">Ajouter un enfant</a>
    </header>

    <?php if (!$kids) { ?>
        <div class="card empty-state">Aucun enfant enregistré pour le moment.</div>
    <?php } else { ?>
        <div class="kid-grid">
            <?php foreach ($kids as $kid) { ?>
                <article class="card kid-card">
                    <header>
                        <span class="avatar avatar-kid" aria-hidden="true"><?= e(initials($kid->prenom . ' ' . $kid->nom)) ?></span>
                        <div>
                            <h2><?= e($kid->prenom . ' ' . $kid->nom) ?></h2>
                            <p class="muted"><?= e(child_age($kid->date_naissance)) ?> · né(e) le <?= e(format_date($kid->date_naissance, false)) ?></p>
                        </div>
                    </header>
                    <dl class="kid-details">
                        <div><dt>Problèmes médicaux</dt><dd><?= $kid->prob_medicaux ? e($kid->prob_medicaux) : '<span class="muted">Aucun</span>' ?></dd></div>
                        <div><dt>Allergies</dt><dd><?= $kid->allergies ? e($kid->allergies) : '<span class="muted">Aucune</span>' ?></dd></div>
                        <div><dt>Contacts d'urgence</dt>
                            <dd>
                                <?= e($kid->personne_1) ?> · <a href="tel:<?= e($kid->tel_1) ?>"><?= e(format_phone($kid->tel_1)) ?></a>
                                <?php if ($kid->personne_2) { ?>
                                    <br><?= e($kid->personne_2) ?> · <a href="tel:<?= e($kid->tel_2) ?>"><?= e(format_phone($kid->tel_2)) ?></a>
                                <?php } ?>
                            </dd>
                        </div>
                    </dl>
                </article>
            <?php } ?>
        </div>
    <?php } ?>
</div>
