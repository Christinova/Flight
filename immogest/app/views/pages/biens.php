<?php
$url = function (array $changes = []) use ($f): string {
    $defaults = ['q' => '', 'type' => 0, 'statut' => '', 'tri' => 'date', 'sens' => 'desc', 'page' => 1];
    $params = array_merge($f, $changes);
    foreach ($defaults as $key => $value) {
        if (($params[$key] ?? $value) === $value) {
            unset($params[$key]);
        }
    }
    return '/biens' . ($params ? '?' . http_build_query($params) : '');
};

$colonnes = [
    'titre' => 'Titre',
    'type' => 'Type',
    'ville' => 'Ville',
    'surface' => 'Surface',
    'prix' => 'Prix',
    'statut' => 'Statut',
    'date' => 'Date',
];
$filtresActifs = $f['q'] !== '' || $f['type'] > 0 || $f['statut'] !== '';
$retour = safeLocalReturn($_SERVER['REQUEST_URI'] ?? '/biens', '/biens');
$retourEncode = rawurlencode($retour);
?>
<nav class="ariane" aria-label="Fil d'Ariane">
    <a href="/">Accueil</a> › <?= e($titre) ?>
</nav>

<h1><?= e($titre) ?></h1>

<p><a class="bouton" href="/biens/nouveau?retour=<?= e($retourEncode) ?>">+ Ajouter un bien</a></p>

<form method="get" action="/biens" class="filtres">
    <div class="champ">
        <label for="q">Recherche</label>
        <input type="search" id="q" name="q" maxlength="100"
               placeholder="Titre, ville ou adresse" value="<?= e($f['q']) ?>">
    </div>

    <div class="champ">
        <label for="type">Type</label>
        <select id="type" name="type">
            <option value="0">Tous les types</option>
            <?php foreach ($types as $type): ?>
                <option value="<?= (int) $type['id'] ?>" <?= $f['type'] === (int) $type['id'] ? 'selected' : '' ?>>
                    <?= e($type['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="champ">
        <label for="statut">Statut</label>
        <select id="statut" name="statut">
            <option value="">Tous les statuts</option>
            <?php foreach ($statuts as $key => $label): ?>
                <option value="<?= e($key) ?>" <?= $f['statut'] === $key ? 'selected' : '' ?>>
                    <?= e($label) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <input type="hidden" name="tri" value="<?= e($f['tri']) ?>">
    <input type="hidden" name="sens" value="<?= e($f['sens']) ?>">

    <div>
        <button type="submit" class="bouton">Filtrer</button>
        <?php if ($filtresActifs): ?>
            <a href="/biens">Réinitialiser</a>
        <?php endif; ?>
    </div>
</form>

<?php if ($total === 0): ?>
    <div class="vide">
        <?php if ($filtresActifs): ?>
            <p><strong>Aucun résultat</strong> pour ces critères.</p>
            <p><a class="bouton secondaire" href="/biens">Réinitialiser les filtres</a></p>
        <?php else: ?>
            <p><strong>Aucun bien pour le moment.</strong></p>
            <p><a class="bouton" href="/biens/nouveau">Ajouter mon premier bien</a></p>
        <?php endif; ?>
    </div>
<?php else: ?>
    <p class="compteur"><strong><?= (int) $total ?></strong> bien(s) trouvé(s)</p>

    <div class="table-defilante">
        <table class="tableau">
            <thead>
                <tr>
                <?php foreach ($colonnes as $key => $label):
                    $actif = $f['tri'] === $key;
                    $sensSuivant = ($actif && $f['sens'] === 'asc') ? 'desc' : 'asc';
                    $aria = $actif ? ($f['sens'] === 'asc' ? 'ascending' : 'descending') : 'none';
                    $fleche = $actif ? ($f['sens'] === 'asc' ? ' ▲' : ' ▼') : '';
                ?>
                    <th aria-sort="<?= $aria ?>">
                        <a href="<?= e($url(['tri' => $key, 'sens' => $sensSuivant, 'page' => 1])) ?>"><?= e($label . $fleche) ?></a>
                    </th>
                <?php endforeach; ?>
                <?php if ($estAdmin): ?><th>Agent</th><?php endif; ?>
                <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($liste as $bien): ?>
                <tr>
                    <td><a href="/biens/<?= (int) $bien['id'] ?>?retour=<?= e($retourEncode) ?>"><?= e($bien['titre']) ?></a><br><small><?= e($bien['adresse']) ?></small></td>
                    <td><?= e($bien['type_nom']) ?></td>
                    <td><?= e($bien['ville']) ?></td>
                    <td><?= e(number_format((float) $bien['surface'], 0, ',', ' ')) ?> m²</td>
                    <td><?= e(number_format((float) $bien['prix'], 0, ',', ' ')) ?></td>
                    <td>
                        <span class="badge badge-<?= e($bien['statut']) ?>"><?= e($statuts[$bien['statut']] ?? $bien['statut']) ?></span>
                    </td>
                    <td><?= e($bien['created_at']) ?></td>
                    <?php if ($estAdmin): ?><td><?= e($bien['agent_nom']) ?></td><?php endif; ?>
                    <td><?php if ((int) $bien['user_id'] === (int) $_SESSION['user']['id']): ?><a href="/biens/<?= (int) $bien['id'] ?>/modifier?retour=<?= e($retourEncode) ?>">Modifier</a> · <a href="/biens/<?= (int) $bien['id'] ?>/supprimer?retour=<?= e($retourEncode) ?>">Supprimer</a><?php endif; ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($pages > 1): ?>
        <nav class="pagination" aria-label="Pagination">
            <?php if ($page > 1): ?>
                <a href="<?= e($url(['page' => $page - 1])) ?>">← Précédent</a>
            <?php endif; ?>
            <span>Page <?= (int) $page ?> sur <?= (int) $pages ?></span>
            <?php if ($page < $pages): ?>
                <a href="<?= e($url(['page' => $page + 1])) ?>">Suivant →</a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
<?php endif; ?>
