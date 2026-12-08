<section class="produits-entete">

    <p class="produits-surtitre">BIENVENUE SUR IMMOGEST</p>

    <h1>Trouvez ce dont vous avez besoin.</h1>

    <p>
        Découvrez des biens et équipements proposés à la location
        par notre communauté.
    </p>

</section>


<form method="get" action="/produits" class="produits-filtres">

    <div class="champ">
        <label for="q">Que recherchez-vous ?</label>

        <input
            type="search"
            id="q"
            name="q"
            placeholder="Maison, voiture, ordinateur..."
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


<div class="produits-titre">

    <div>
        <h2>Les annonces disponibles</h2>

        <p>Découvrez les dernières offres de location.</p>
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

                    <a href="/produits/<?= (int) $produit['id'] ?>"
                       class="bouton secondaire produit-bouton">

                        Voir les détails

                    </a>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

<?php endif; ?>