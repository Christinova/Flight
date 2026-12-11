<section class="produits-entete">

    <p class="produits-surtitre">LOCATION IMMOBILIÈRE</p>

    <h1>Trouvez votre prochain logement.</h1>

    <p>
        Consultez les logements disponibles proposés directement par leurs propriétaires.
    </p>

</section>


<form method="get" action="/produits" class="produits-filtres">
    <?php if ($filtreStockBas): ?><input type="hidden" name="stock_bas" value="1"><?php endif; ?>

    <div class="champ">
        <label for="q">Quel logement recherchez-vous ?</label>

        <input
            type="search"
            id="q"
            name="q"
            placeholder="Maison, appartement, studio..."
            value="<?= e($recherche) ?>"
        >
    </div>

    <div class="champ">
        <label for="categorie">Catégorie</label>

        <select id="categorie" name="categorie">

            <option value="0">Toutes les catégories</option>

            <?php foreach ($categories as $categorie): ?>

                <option
                    value="<?= (int) $categorie['id'] ?>"
                    <?= $categorieSelectionnee === (int) $categorie['id'] ? 'selected' : '' ?>
                >
                    <?= e($categorie['nom']) ?>
                </option>

            <?php endforeach; ?>

        </select>
    </div>

    <button type="submit" class="bouton">
        Rechercher
    </button>

</form>

<?php if ($filtreStockBas): ?>
    <p class="dashboard-alerte-info" role="status">
        Filtre actif : annonces disponibles dans les catégories qui comptent <?= DashboardModel::SEUIL_STOCK_BAS ?> annonces ou moins.
        <a href="/produits">Retirer ce filtre</a>
    </p>
<?php endif; ?>


<div class="produits-titre">

    <div>
        <h2>Logements disponibles</h2>

        <p>Des biens proposés à la location par leurs propriétaires.</p>
    </div>

    <span class="produits-compteur">
        <?= count($produits) ?> annonce(s)
    </span>

</div>


<?php if (count($produits) === 0): ?>

    <div class="vide">

        <p><strong>Aucune annonce disponible.</strong></p>

        <p>
            Essayez une autre recherche ou choisissez une autre catégorie.
        </p>

        <a href="/produits" class="bouton secondaire">
            Voir toutes les annonces
        </a>

    </div>

<?php else: ?>

    <div class="grille-produits">

        <?php foreach ($produits as $produit): ?>

            <article class="carte-produit">

                <div class="produit-image">

                    <span class="produit-categorie">
                        <?= e($produit['categorie_nom']) ?>
                    </span>

                    <span class="produit-disponible">
                        Disponible
                    </span>

                    <div class="produit-illustration">
                        <?= e(mb_strtoupper(mb_substr($produit['categorie_nom'], 0, 1))) ?>
                    </div>

                </div>


                <div class="produit-contenu">

                    <h3><?= e($produit['titre']) ?></h3>

                    <p class="produit-description">
                        <?= e($produit['description']) ?>
                    </p>

                    <p class="produit-ville">
                        <?= e($produit['ville'] ?: 'Localisation non précisée') ?>
                    </p>

                    <div class="produit-prix">

                        <strong>
                            <?= e(number_format((float) $produit['prix'], 0, ',', ' ')) ?>
                            Ar
                        </strong>

                        <span>
                            /
                            <?= e($produit['unite_prix']) ?>
                        </span>

                    </div>

                    <div class="produit-proprietaire">

                        Proposé par
                        <strong><?= e($produit['proprietaire_nom']) ?></strong>

                    </div>

                    <a href="/produits/<?= (int) $produit['id'] ?>?retour=<?= e(rawurlencode(safeLocalReturn('/produits?' . http_build_query(['q' => $recherche, 'categorie' => $categorieSelectionnee]), '/produits'))) ?>"
                       class="bouton secondaire produit-bouton">

                        Voir les détails

                    </a>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

<?php endif; ?>
