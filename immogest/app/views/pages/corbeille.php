<?php
$dateFr = function (?string $d): string {
    if (!$d) {
        return '';
    }
    $dt = new DateTime($d, new DateTimeZone('UTC'));
    return $dt->setTimezone(new DateTimeZone(date_default_timezone_get()))->format('d/m/Y à H:i');
};
?>
<nav class="ariane" aria-label="Fil d'Ariane">
    <a href="/">Accueil</a> › Corbeille
</nav>

<h1>Corbeille</h1>
<p>Les biens supprimés restent ici. Vous pouvez les restaurer ou les supprimer définitivement.</p>

<?php if ($total === 0): ?>
    <div class="vide">
        <p><strong>La corbeille est vide.</strong></p>
        <p><a class="bouton secondaire" href="/biens">Retour à mes biens</a></p>
    </div>
<?php else: ?>
    <p class="compteur">
        <strong><?= (int) $total ?></strong> bien(s) dans la corbeille
        <?php if ($total > count($liste)): ?>
            (les <?= count($liste) ?> plus récents sont affichés)
        <?php endif; ?>
    </p>
    <div class="table-defilante">
        <table class="tableau">
            <thead>
                <tr><th>Titre</th><th>Type</th><th>Ville</th><th>Supprimé le</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php foreach ($liste as $b): ?>
                <tr>
                    <td><?= e($b['titre']) ?></td>
                    <td><?= e($b['type_nom']) ?></td>
                    <td><?= e($b['ville']) ?></td>
                    <td><?= e($dateFr($b['deleted_at'])) ?></td>
                    <td class="actions-ligne">
                        <form method="post" action="/biens/<?= (int) $b['id'] ?>/restaurer" data-prevent-double-submit>
                            <?= csrfField() ?>
                            <button type="submit" class="bouton petit">Restaurer</button>
                        </form>
                        <?php if (currentRole() === 'admin'): ?>
                        <a href="/biens/<?= (int) $b['id'] ?>/supprimer-definitivement">Supprimer définitivement</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
