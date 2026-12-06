<?php
$roles = [
    'creche' => 'Une crèche',
    'babysitter' => 'Un(e) baby-sitter',
    'assistantemater' => 'Un(e) assistant(e) maternel(le)',
];
$total = array_sum($counts);
?>
<section class="hero">
    <div class="hero-inner">
        <h1>Faire garder votre <span class="highlight">enfant</span><br> n'a jamais été aussi simple.</h1>
        <p class="hero-sub">
            <?= (int) $total ?> professionnels de la garde d'enfants près de chez vous :
            crèches, assistant(e)s maternel(le)s et baby-sitters.
        </p>

        <form class="search" id="search-form" action="index.php" method="get" role="search">
            <input type="hidden" name="page" value="home">
            <label class="search-field">
                <span>Où ?</span>
                <input type="search" id="location-search" name="q" value="<?= e($place) ?>"
                       placeholder="Adresse, ville ou code postal" autocomplete="off">
            </label>
            <label class="search-field">
                <span>Que cherchez-vous ?</span>
                <select name="role" id="sitter-select">
                    <option value="">Tous les modes de garde</option>
                    <?php foreach ($roles as $value => $label) { ?>
                        <option value="<?= e($value) ?>" <?= $role === $value ? 'selected' : '' ?>>
                            <?= e($label) ?> (<?= (int) ($counts[$value] ?? 0) ?>)
                        </option>
                    <?php } ?>
                </select>
            </label>
            <button type="submit" class="btn btn-search" id="btnSearch">Rechercher</button>
        </form>
        <p class="search-status" id="search-status" role="status" aria-live="polite"></p>
    </div>
</section>

<section class="finder" id="resultats">
    <aside class="results">
        <div class="results-head">
            <h2 id="results-title">Professionnels</h2>
            <div class="legend" aria-label="Légende de la carte">
                <span><i class="dot dot-creche"></i>Crèche</span>
                <span><i class="dot dot-assistantemater"></i>Assistant(e) mat.</span>
                <span><i class="dot dot-babysitter"></i>Baby-sitter</span>
            </div>
        </div>
        <ol class="results-list" id="results-list">
            <li class="results-loading">Chargement des professionnels…</li>
        </ol>
    </aside>
    <div id="maCarte" class="map" aria-label="Carte des professionnels"></div>
</section>
