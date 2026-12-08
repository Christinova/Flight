<?php require __DIR__ . '/../include/header.php'; ?>

<p><a href="/biens">&larr; Retour à la liste des biens</a></p>
<h1><?= e($titre) ?></h1>

<?php if ($errors !== []): ?>
    <div class="alert alert-danger" role="alert">
        <p>Vérifiez les informations suivantes :</p>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form class="formulaire formulaire-bien" action="<?= e($action) ?>" method="post">
    <input type="hidden" name="_csrf_token" value="<?= e($csrfToken) ?>">
    <div class="grille-formulaire">
        <div class="champ">
            <label for="titre">Titre</label>
            <input id="titre" name="titre" type="text" maxlength="150" value="<?= e($bien['titre']) ?>" required>
        </div>
        <div class="champ">
            <label for="type_id">Type de bien</label>
            <select id="type_id" name="type_id" required>
                <option value="">Choisir un type</option>
                <?php foreach ($types as $type): ?>
                    <option value="<?= (int) $type['id'] ?>" <?= (string) $bien['type_id'] === (string) $type['id'] ? 'selected' : '' ?>>
                        <?= e($type['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="champ">
            <label for="statut">Statut</label>
            <select id="statut" name="statut" required>
                <?php foreach (['disponible' => 'Disponible', 'reserve' => 'Réservé', 'vendu' => 'Vendu'] as $value => $label): ?>
                    <option value="<?= e($value) ?>" <?= $bien['statut'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="champ">
            <label for="prix">Prix (€)</label>
            <input id="prix" name="prix" type="number" min="0.01" step="0.01" value="<?= e($bien['prix']) ?>" required>
        </div>
        <div class="champ">
            <label for="surface">Surface (m²)</label>
            <input id="surface" name="surface" type="number" min="0.01" step="0.01" value="<?= e($bien['surface']) ?>">
        </div>
        <div class="champ">
            <label for="ville">Ville</label>
            <input id="ville" name="ville" type="text" maxlength="120" value="<?= e($bien['ville']) ?>">
        </div>
        <div class="champ champ-large">
            <label for="adresse">Adresse</label>
            <input id="adresse" name="adresse" type="text" maxlength="255" value="<?= e($bien['adresse']) ?>">
        </div>
        <div class="champ champ-large">
            <label for="description">Description</label>
            <textarea id="description" name="description" maxlength="5000" rows="6"><?= e($bien['description']) ?></textarea>
        </div>
    </div>
    <div class="actions-formulaire">
        <button class="bouton" type="submit"><?= isset($bien['id']) ? 'Enregistrer les modifications' : 'Ajouter le bien' ?></button>
        <a class="bouton secondaire" href="/biens">Annuler</a>
    </div>
</form>

<?php require __DIR__ . '/../include/footer.php'; ?>