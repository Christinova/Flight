<nav class="ariane" aria-label="Fil d'Ariane">
    <a href="/">Accueil</a> › <a href="<?= e($retour) ?>">Locations</a> ›
    <?= e($produit['titre'] ?? 'Annonce introuvable') ?>
</nav>

<?php if ($produit === null): ?>
    <section class="produit-detail produit-detail-introuvable">
        <p class="produits-surtitre">LOCATION IMMOBILIÈRE</p>
        <h1>Cette annonce n'est plus disponible.</h1>
        <p>Elle a peut-être été retirée ou louée entre-temps.</p>
        <a href="<?= e($retour) ?>" class="bouton">Retour aux locations</a>
    </section>
<?php else: ?>
    <article class="produit-detail">
        <div class="produit-detail-visuel" aria-hidden="true">
            <span class="produit-categorie"><?= e($produit['categorie_nom']) ?></span>
            <span class="produit-disponible">Disponible</span>
            <div class="produit-illustration">
                <?= e(mb_strtoupper(mb_substr($produit['categorie_nom'], 0, 1))) ?>
            </div>
        </div>

        <div class="produit-detail-contenu">
            <p class="produits-surtitre">LOGEMENT À LOUER</p>
            <h1><?= e($produit['titre']) ?></h1>

            <div class="produit-detail-prix">
                <strong><?= e(number_format((float) $produit['prix'], 0, ',', ' ')) ?> Ar</strong>
                <span>/ <?= e($produit['unite_prix']) ?></span>
            </div>

            <h2>Description</h2>
            <p class="produit-detail-description"><?= nl2br(e($produit['description'])) ?></p>

            <dl class="produit-detail-infos">
                <div>
                    <dt>Catégorie</dt>
                    <dd><?= e($produit['categorie_nom']) ?></dd>
                </div>
                <?php if (!empty($produit['ville'])): ?>
                    <div>
                        <dt>Ville</dt>
                        <dd><?= e($produit['ville']) ?></dd>
                    </div>
                <?php endif; ?>
                <?php if (!empty($produit['adresse'])): ?>
                    <div>
                        <dt>Adresse</dt>
                        <dd><?= e($produit['adresse']) ?></dd>
                    </div>
                <?php endif; ?>
                <div>
                    <dt>Propriétaire</dt>
                    <dd><?= e($produit['proprietaire_nom']) ?></dd>
                </div>
            </dl>

            <a href="<?= e($retour) ?>" class="bouton secondaire">Retour aux locations</a>
        </div>
    </article>
<?php endif; ?>
