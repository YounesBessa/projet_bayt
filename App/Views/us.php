<?php
$team = [
    ['name' => 'Benjamin H.', 'role' => 'Chef de projet', 'github' => null],
    ['name' => 'Allan L.', 'role' => 'Développeur back-end', 'github' => 'hhhallan'],
    ['name' => 'Taïr F.', 'role' => 'Développeur back-end', 'github' => 'TairFall'],
    ['name' => 'Younès B.', 'role' => 'Développeur front-end', 'github' => 'YounesBessa'],
];
?>
<div class="page">
    <header class="page-head page-head-center">
        <div>
            <p class="eyebrow">L'équipe</p>
            <h1>Qui sommes-nous ?</h1>
            <p class="lead">Quatre étudiants de la NFactory School à Rouen, réunis pendant trois semaines
                autour d'un projet d'économie collaborative : faciliter la garde d'enfants entre voisins.</p>
        </div>
    </header>

    <div class="team-grid">
        <?php foreach ($team as $member) { ?>
            <article class="card member">
                <span class="avatar avatar-lg avatar-team" aria-hidden="true"><?= e(initials($member['name'])) ?></span>
                <h2><?= e($member['name']) ?></h2>
                <p class="muted"><?= e($member['role']) ?></p>
                <?php if ($member['github']) { ?>
                    <a href="https://github.com/<?= e($member['github']) ?>" target="_blank" rel="noopener">@<?= e($member['github']) ?></a>
                <?php } ?>
            </article>
        <?php } ?>
    </div>

    <section class="card contact-card">
        <h2>Nos coordonnées</h2>
        <p>NFactory School<br>24 place Saint-Marc, 76000 Rouen<br>
            <a href="https://nfactory.school/" target="_blank" rel="noopener">nfactory.school</a></p>
    </section>
</div>
