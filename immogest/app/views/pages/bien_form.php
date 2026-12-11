<?php
$classe = fn(string $cle): string => isset($erreurs[$cle]) ? 'champ champ-erreur' : 'champ';
$v = fn(string $cle): string => (string) ($valeurs[$cle] ?? '');
?>
<nav class="ariane" aria-label="Fil d'Ariane">
    <a href="/">Accueil</a> › <a href="<?= e($retour) ?>">Mes biens</a> › <?= e($titre) ?>
</nav>

<h1><?= e($titre) ?></h1>

<?php if ($erreurs): ?>
    <div class="flash flash-erreur" role="alert">
        <strong>Erreur :</strong> le formulaire contient <?= count($erreurs) ?> erreur(s), corrigez-les ci-dessous.
    </div>
<?php endif; ?>

<form method="post" action="<?= e($action) ?>" class="formulaire formulaire-large"
      data-prevent-double-submit <?= $requestKey !== null ? 'data-network-resilient' : '' ?>>
    <?= csrfField() ?>
    <?php if ($requestKey !== null): ?><input type="hidden" name="_request_key" value="<?= e($requestKey) ?>"><?php endif; ?>
    <input type="hidden" name="retour" value="<?= e($retour) ?>">
    <div class="<?= $classe('titre') ?>">
        <label for="titre">Titre</label>
        <input type="text" id="titre" name="titre" minlength="3" maxlength="150" required
               aria-invalid="<?= isset($erreurs['titre']) ? 'true' : 'false' ?>"
               aria-describedby="<?= isset($erreurs['titre']) ? 'erreur-titre' : '' ?>"
               value="<?= e($v('titre')) ?>">
        <?php if (isset($erreurs['titre'])): ?><p class="erreur" id="erreur-titre"><?= e($erreurs['titre']) ?></p><?php endif; ?>
    </div>

    <div class="<?= $classe('type_id') ?>">
        <label for="type_id">Type de bien</label>
        <select id="type_id" name="type_id" required aria-invalid="<?= isset($erreurs['type_id']) ? 'true' : 'false' ?>">
            <option value="">Choisir un type</option>
            <?php foreach ($types as $t): ?>
                <option value="<?= (int) $t['id'] ?>" <?= $v('type_id') === (string) $t['id'] ? 'selected' : '' ?>>
                    <?= e($t['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($erreurs['type_id'])): ?><p class="erreur" role="alert"><?= e($erreurs['type_id']) ?></p><?php endif; ?>
    </div>

    <div class="<?= $classe('adresse') ?>">
        <label for="adresse">Adresse</label>
        <input type="text" id="adresse" name="adresse" minlength="5" maxlength="200" required
               aria-invalid="<?= isset($erreurs['adresse']) ? 'true' : 'false' ?>" value="<?= e($v('adresse')) ?>">
        <?php if (isset($erreurs['adresse'])): ?><p class="erreur" role="alert"><?= e($erreurs['adresse']) ?></p><?php endif; ?>
    </div>

    <div class="<?= $classe('ville') ?>">
        <label for="ville">Ville</label>
        <input type="text" id="ville" name="ville" minlength="2" maxlength="100" required
               aria-invalid="<?= isset($erreurs['ville']) ? 'true' : 'false' ?>" value="<?= e($v('ville')) ?>">
        <?php if (isset($erreurs['ville'])): ?><p class="erreur" role="alert"><?= e($erreurs['ville']) ?></p><?php endif; ?>
    </div>

    <div class="ligne">
        <div class="<?= $classe('surface') ?>">
            <label for="surface">Surface (m²)</label>
            <input type="text" inputmode="decimal" id="surface" name="surface" required
                   pattern="[0-9   ]+([,.][0-9]{1,2})?" aria-invalid="<?= isset($erreurs['surface']) ? 'true' : 'false' ?>"
                   value="<?= e($v('surface')) ?>">
            <?php if (isset($erreurs['surface'])): ?><p class="erreur" role="alert"><?= e($erreurs['surface']) ?></p><?php endif; ?>
        </div>

        <div class="<?= $classe('prix') ?>">
            <label for="prix">Prix</label>
            <input type="text" inputmode="decimal" id="prix" name="prix" required
                   pattern="[0-9   ]+([,.][0-9]{1,2})?" aria-invalid="<?= isset($erreurs['prix']) ? 'true' : 'false' ?>"
                   value="<?= e($v('prix')) ?>">
            <?php if (isset($erreurs['prix'])): ?><p class="erreur" role="alert"><?= e($erreurs['prix']) ?></p><?php endif; ?>
        </div>
    </div>

    <div class="<?= $classe('statut') ?>">
        <label for="statut">Statut</label>
        <select id="statut" name="statut" required aria-invalid="<?= isset($erreurs['statut']) ? 'true' : 'false' ?>">
            <?php foreach ($statuts as $cle => $libelle): ?>
                <option value="<?= e($cle) ?>" <?= $v('statut') === $cle ? 'selected' : '' ?>><?= e($libelle) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($erreurs['statut'])): ?><p class="erreur" role="alert"><?= e($erreurs['statut']) ?></p><?php endif; ?>
    </div>

    <button type="submit" class="bouton">Enregistrer</button>
    <a href="<?= e($retour) ?>">Annuler</a>
</form>
