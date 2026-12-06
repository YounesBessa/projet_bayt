<?php
use Core\Auth;

$currentPage = $_GET['page'] ?? 'home';
$navLink = static function (string $page, string $label) use ($currentPage): string {
    $active = $currentPage === $page ? ' aria-current="page" class="active"' : '';
    return '<a href="index.php?page=' . e($page) . '"' . $active . '>' . e($label) . '</a>';
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="BAYT met en relation les parents avec des crèches, assistant(e)s maternel(le)s et baby-sitters près de chez eux.">
    <title><?= e(($title ?? 'Accueil') . ' · BAYT') ?></title>
    <link rel="icon" href="assets/img/logo.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php if (!empty($leaflet)) { ?>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
              integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <?php } ?>
    <link rel="stylesheet" href="assets/css/style.css?v=2">
</head>

<body>
<?php if (is_demo()) { ?>
    <div class="demo-banner" role="note">
        Démo : données fictives réinitialisées chaque nuit, aucun e-mail n'est envoyé.
        <?php if (!Auth::check()) { ?><a href="index.php?page=log">Comptes de démonstration</a><?php } ?>
    </div>
<?php } ?>

<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="index.php" aria-label="BAYT, accueil">
            <img src="assets/img/logo.svg" alt="" width="34" height="34">
            <span>BAYT</span>
        </a>

        <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-label="Ouvrir le menu">
        <label for="nav-toggle" class="nav-burger" aria-hidden="true"><span></span></label>

        <nav class="site-nav" aria-label="Navigation principale">
            <?= $navLink('home', 'Trouver une garde') ?>
            <?= $navLink('about', 'À propos') ?>
            <?= $navLink('us', "L'équipe") ?>
            <span class="nav-sep"></span>
            <?php if (Auth::check()) { ?>
                <a class="btn btn-small btn-light" href="index.php?page=dashboard">
                    <?= e(Auth::user()['prenom']) ?> · Tableau de bord
                </a>
                <form method="post" action="index.php?page=logout" class="inline-form">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-small btn-ghost">Déconnexion</button>
                </form>
            <?php } else { ?>
                <a class="btn btn-small btn-ghost" href="index.php?page=log">Se connecter</a>
                <a class="btn btn-small" href="index.php?page=sign">S'inscrire</a>
            <?php } ?>
        </nav>
    </div>
</header>

<main class="site-main">
    <?php if (!empty($flashes)) { ?>
        <div class="flashes">
            <?php foreach ($flashes as $flash) { ?>
                <p class="flash flash-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></p>
            <?php } ?>
        </div>
    <?php } ?>
    <?= $content ?? '' ?>
</main>

<footer class="site-footer">
    <div class="footer-inner">
        <p><strong>BAYT</strong> · projet étudiant NFactory (2021), plateforme de mise en relation parents / professionnels de la garde d'enfants.</p>
        <p>
            <a href="index.php?page=about">À propos</a> ·
            <a href="index.php?page=us">L'équipe</a> ·
            Carte © <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>
        </p>
    </div>
</footer>

<?php if (!empty($leaflet)) { ?>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<?php } ?>
<?php if (!empty($jquery)) { ?>
    <script src="https://code.jquery.com/jquery-3.8.0.min.js"
            integrity="sha384-y+mmtWM/UTOfSHNDviSCB4KK3sjOB+d26CdhTfXdfo+iil53SyrMmplvPuHHGfaD" crossorigin="anonymous"></script>
<?php } ?>
<?php foreach ($scripts ?? [] as $script) { ?>
    <script src="assets/js/<?= e($script) ?>?v=2"></script>
<?php } ?>
</body>
</html>
