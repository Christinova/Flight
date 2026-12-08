<?php
$statusLabels = [
    'disponible' => 'Disponible',
    'reserve' => 'Réservé',
    'vendu' => 'Vendu',
];
require __DIR__ . '/../include/header.php';
?>

<p><a href="/biens">&larr; Retour à la liste des biens</a></p>
<article class="bien-detail">
    <div class="bien-entete">
        <h1><?= e($bien['titre']) ?></h1>
        <a class="bouton secondaire" href="/biens/<?= (int) $bien['id'] ?>/modifier">Modifier</a>
    </div>
    <p><span class="badge badge-<?= e($bien['statut']) ?>"><?= e($statusLabels[$bien['statut']] ?? $bien['statut']) ?></span></p>
    <dl class="bien-informations">
        <div>
            <dt>Type</dt>
            <dd><?= e($bien['type']) ?></dd>
        </div>
        <div>
            <dt>Prix</dt>
            <dd><?= e(formatPrice((float) $bien['prix'])) ?></dd>
        </div>
        <div>
            <dt>Surface</dt>
            <dd><?= $bien['surface'] === null ? 'Non renseignée' : e(number_format((float) $bien['surface'], 1, ',', ' ') . ' m²') ?></dd>
        </div>
        <div>
            <dt>Adresse</dt>
            <dd><?= e(implode(', ', array_filter([$bien['adresse'], $bien['ville']]))) ?: 'Non renseignée' ?></dd>
        </div>
        <div>
            <dt>Ajouté le</dt>
            <dd><?= e($bien['created_at']) ?></dd>
        </div>
    </dl>
    <section class="bien-description">
        <h2>Description</h2>
        <p><?= $bien['description'] !== null && trim($bien['description']) !== '' ? nl2br(e($bien['description'])) : 'Aucune description renseignée.' ?></p>
    </section>
</article>

<?php require __DIR__ . '/../include/footer.php'; ?>