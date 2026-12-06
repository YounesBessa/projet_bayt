<div class="page page-narrow">
    <a class="back-link" href="index.php?page=dashboard">← Tableau de bord</a>
    <div class="card">
        <h1>Ma localisation</h1>
        <p class="muted">Votre adresse permet aux parents de vous trouver sur la carte. Seule la position du point est affichée publiquement avec votre adresse.</p>

        <form method="post" action="index.php?page=insert" id="loc-form" class="form-grid" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="lat" id="lat" value="<?= e($pro->lat) ?>">
            <input type="hidden" name="lon" id="lon" value="<?= e($pro->lon) ?>">

            <label class="field field-full">
                <span>Adresse</span>
                <input type="text" name="adresse" id="adresse" required maxlength="150"
                       value="<?= e($pro->adresse) ?>" placeholder="12 rue Jeanne d'Arc">
            </label>
            <label class="field">
                <span>Code postal</span>
                <input type="text" name="code_postal" id="codePostal" required inputmode="numeric" pattern="\d{5}" maxlength="5"
                       value="<?= e($pro->code_postal) ?>" placeholder="76000">
            </label>
            <label class="field">
                <span>Ville</span>
                <input type="text" name="ville" id="ville" required maxlength="80" value="<?= e($pro->ville) ?>" placeholder="Rouen">
            </label>

            <div class="field-full">
                <div id="loc-map" class="mini-map" aria-label="Aperçu de la position"></div>
                <p class="form-hint" id="loc-status" role="status" aria-live="polite"></p>
            </div>

            <div class="field-full form-actions">
                <button type="button" class="btn btn-ghost" id="btn-preview">Vérifier sur la carte</button>
                <button type="submit" class="btn" id="btn">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
