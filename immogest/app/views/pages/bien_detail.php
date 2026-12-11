<?php
$dateFr = function (?string $d): string {
    if (!$d) {
        return '';
    }
    $dt = new DateTime($d, new DateTimeZone('UTC'));
    return $dt->setTimezone(new DateTimeZone(date_default_timezone_get()))->format('d/m/Y à H:i');
};
$badge = fn(string $s): string =>
    '<span class="badge badge-' . e($s) . '">' . e($statuts[$s] ?? $s) . '</span>';
?>
<nav class="ariane" aria-label="Fil d'Ariane">
    <a href="/">Accueil</a> ›
    <a href="<?= e($retour) ?>"><?= $estAdmin ? 'Tous les biens' : 'Mes biens' ?></a> ›
    <?= e($bien['titre']) ?>
</nav>

<h1><?= e($bien['titre']) ?> <?= $badge($bien['statut']) ?></h1>

<div class="actions">
    <a class="bouton secondaire" href="<?= e($retour) ?>">← Retour à la liste</a>
    <?php if ($peutModifier): ?>
        <a class="bouton" href="/biens/<?= (int) $bien['id'] ?>/modifier?retour=<?= e(rawurlencode($retour)) ?>">Modifier</a>
        <a class="bouton danger" href="/biens/<?= (int) $bien['id'] ?>/supprimer?retour=<?= e(rawurlencode($retour)) ?>">Supprimer</a>
    <?php endif; ?>
</div>

<section class="fiche" aria-labelledby="titre-infos">
    <h2 id="titre-infos">Informations</h2>
    <dl>
        <dt>Type</dt>     <dd><?= e($bien['type_nom']) ?></dd>
        <dt>Adresse</dt>  <dd><?= e($bien['adresse']) ?></dd>
        <dt>Ville</dt>    <dd><?= e($bien['ville']) ?></dd>
        <dt>Surface</dt>  <dd><?= e(number_format((float) $bien['surface'], 2, ',', ' ')) ?> m²</dd>
        <dt>Prix</dt>     <dd><?= e(number_format((float) $bien['prix'], 0, ',', ' ')) ?></dd>
        <dt>Statut</dt>   <dd><?= $badge($bien['statut']) ?></dd>
        <?php if ($estAdmin): ?>
            <dt>Agent</dt><dd><?= e($bien['agent_nom']) ?></dd>
        <?php endif; ?>
        <dt>Ajouté le</dt><dd><?= e($dateFr($bien['created_at'])) ?></dd>
        <?php if ($bien['updated_at']): ?>
            <dt>Modifié le</dt><dd><?= e($dateFr($bien['updated_at'])) ?></dd>
        <?php endif; ?>
    </dl>
</section>

<section class="historique" aria-labelledby="titre-historique">
    <h2 id="titre-historique">Historique des statuts</h2>
    <?php if (!$historique): ?>
        <p>Aucun changement enregistré.</p>
    <?php else: ?>
        <ol>
        <?php foreach ($historique as $h): ?>
            <li>
                <strong><?= e($dateFr($h['created_at'])) ?></strong> :
                <?php if ($h['ancien_statut'] === null): ?>
                    bien créé, statut <?= $badge($h['nouveau_statut']) ?>
                <?php else: ?>
                    <?= $badge($h['ancien_statut']) ?> → <?= $badge($h['nouveau_statut']) ?>
                <?php endif; ?>
                <small>par <?= e($h['auteur']) ?></small>
            </li>
        <?php endforeach; ?>
        </ol>
    <?php endif; ?>
</section>
