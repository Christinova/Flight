<nav class="ariane" aria-label="Fil d'Ariane">
    <a href="/">Accueil</a> › Tableau de bord
</nav>

<header class="dashboard-entete">
    <div>
        <p class="produits-surtitre">VOTRE ACTIVITÉ IMMOBILIÈRE</p>
        <h1>Tableau de bord</h1>
        <p>Suivez les biens et les annonces de location publiés.</p>
    </div>
    <form method="get" action="/tableau-de-bord" class="dashboard-periode">
        <label for="periode">Période du graphique</label>
        <select id="periode" name="periode">
            <option value="7" <?= $periode === 7 ? 'selected' : '' ?>>7 derniers jours</option>
            <option value="30" <?= $periode === 30 ? 'selected' : '' ?>>30 derniers jours</option>
            <option value="90" <?= $periode === 90 ? 'selected' : '' ?>>90 derniers jours</option>
            <option value="365" <?= $periode === 365 ? 'selected' : '' ?>>12 derniers mois</option>
        </select>
        <button type="submit" class="bouton">Appliquer</button>
    </form>
</header>

<section class="dashboard-section dashboard-alertes" aria-labelledby="titre-alertes">
    <div class="dashboard-section-entete">
        <div>
            <h2 id="titre-alertes">Alertes à traiter</h2>
            <p>Les seuils sont calculés à partir des annonces disponibles et des commandes en base.</p>
        </div>
    </div>
    <?php if ($alertes['categories_stock_bas'] === 0 && $alertes['commandes_en_retard'] === 0): ?>
        <p class="dashboard-alerte dashboard-alerte-ok" role="status">
            <span aria-hidden="true">✓</span>
            <span>Aucune catégorie de location en stock bas et aucune commande en retard.</span>
        </p>
    <?php else: ?>
        <ul class="dashboard-alerte-liste">
            <?php if ($alertes['categories_stock_bas'] > 0): ?>
                <li class="dashboard-alerte" role="alert">
                    <span class="dashboard-alerte-icone" aria-hidden="true">⚠</span>
                    <span><?= (int) $alertes['categories_stock_bas'] ?> catégorie(s) de location ont <?= DashboardModel::SEUIL_STOCK_BAS ?> annonces disponibles ou moins.</span>
                    <a class="bouton secondaire" href="/produits?stock_bas=1">Voir les annonces des catégories concernées</a>
                </li>
            <?php endif; ?>
            <?php if ($alertes['commandes_en_retard'] > 0): ?>
                <li class="dashboard-alerte" role="alert">
                    <span class="dashboard-alerte-icone" aria-hidden="true">⏰</span>
                    <span><?= (int) $alertes['commandes_en_retard'] ?> commande(s) validée(s) attend(ent) une livraison depuis <?= DashboardModel::DELAI_COMMANDE_RETARD_JOURS ?> jours ou plus.</span>
                    <a class="bouton secondaire" href="/commandes?retard=1">Voir les commandes en retard</a>
                </li>
            <?php endif; ?>
        </ul>
    <?php endif; ?>
</section>

<section class="dashboard-section" aria-labelledby="titre-biens">
    <div class="dashboard-section-entete">
        <div>
            <h2 id="titre-biens">Gestion des biens</h2>
            <p>Statistiques pour <?= e($porteeBiens) ?>. Le total correspond à la liste des biens sans filtre.</p>
        </div>
        <a class="bouton secondaire" href="/biens">Voir la liste</a>
    </div>

    <div class="dashboard-cartes">
        <article class="dashboard-carte">
            <span class="dashboard-libelle">Biens ajoutés aujourd'hui</span>
            <strong><?= (int) $biens['ajoutes_aujourdhui'] ?></strong>
            <span>biens actifs</span>
        </article>
        <article class="dashboard-carte">
            <span class="dashboard-libelle">Biens disponibles</span>
            <strong><?= (int) $biens['disponibles'] ?></strong>
            <span>sur <?= (int) $biens['total'] ?> biens actifs</span>
        </article>
        <article class="dashboard-carte">
            <span class="dashboard-libelle">Biens réservés</span>
            <strong><?= (int) $biens['reserves'] ?></strong>
            <span>en attente de finalisation</span>
        </article>
        <article class="dashboard-carte">
            <span class="dashboard-libelle">Biens vendus</span>
            <strong><?= (int) $biens['vendus'] ?></strong>
            <span>biens actifs dans la liste</span>
        </article>
        <article class="dashboard-carte dashboard-carte-large">
            <span class="dashboard-libelle">Valeur affichée des biens disponibles</span>
            <strong><?= e(number_format($biens['valeur_disponible'], 0, ',', ' ')) ?> Ar</strong>
            <span>Somme des prix demandés; ce montant n'est pas un chiffre d'affaires encaissé.</span>
        </article>
    </div>
</section>

<section class="dashboard-section" aria-labelledby="titre-locations">
    <div class="dashboard-section-entete">
        <div>
            <h2 id="titre-locations">Annonces de location</h2>
            <p>Catalogue public de tous les propriétaires, y compris les annonces indisponibles.</p>
        </div>
        <a class="bouton secondaire" href="/produits">Voir les annonces disponibles</a>
    </div>

    <div class="dashboard-cartes">
        <article class="dashboard-carte">
            <span class="dashboard-libelle">Annonces ajoutées aujourd'hui</span>
            <strong><?= (int) $locations['ajoutes_aujourdhui'] ?></strong>
            <span>tous les propriétaires</span>
        </article>
        <article class="dashboard-carte">
            <span class="dashboard-libelle">Locations disponibles</span>
            <strong><?= (int) $locations['disponibles'] ?></strong>
            <span>même total que le catalogue sans filtre</span>
        </article>
        <article class="dashboard-carte">
            <span class="dashboard-libelle">Locations réservées ou louées</span>
            <strong><?= (int) ($locations['reserves'] + $locations['loues']) ?></strong>
            <span><?= (int) $locations['reserves'] ?> réservée(s), <?= (int) $locations['loues'] ?> louée(s)</span>
        </article>
        <article class="dashboard-carte dashboard-carte-large">
            <span class="dashboard-libelle">Loyers mensuels affichés</span>
            <strong><?= e(number_format($locations['loyers_mensuels_affiches'], 0, ',', ' ')) ?> Ar/mois</strong>
            <span>Somme des prix des annonces disponibles au mois; ce n'est pas un revenu encaissé.</span>
        </article>
    </div>
</section>

<section class="dashboard-section dashboard-graphique-section" aria-labelledby="titre-graphique">
    <div class="dashboard-section-entete">
        <div>
            <h2 id="titre-graphique">Annonces créées</h2>
            <p><?= $periode === 365 ? 'Nombre de biens et d’annonces ajoutés par mois.' : 'Nombre de biens et d’annonces ajoutés par jour.' ?></p>
        </div>
    </div>

    <?php
    $maximum = 1;
    foreach ($points as $point) {
        $maximum = max($maximum, $point['biens'], $point['locations']);
    }
    ?>
    <div class="dashboard-legende" aria-label="Légende du graphique">
        <span><i class="dashboard-pastille dashboard-pastille-biens"></i>Biens</span>
        <span><i class="dashboard-pastille dashboard-pastille-locations"></i>Locations</span>
    </div>
    <?php if (!$points): ?>
        <p class="vide">Aucune donnée pour cette période.</p>
    <?php else: ?>
        <div class="dashboard-graphique-defilant">
            <div class="dashboard-graphique" role="list" aria-label="Annonces créées pour la période sélectionnée">
                <?php foreach ($points as $point):
                    $hauteurBien = $point['biens'] === 0 ? 0 : max(3, (int) round($point['biens'] / $maximum * 100));
                    $hauteurLocation = $point['locations'] === 0 ? 0 : max(3, (int) round($point['locations'] / $maximum * 100));
                ?>
                    <div class="dashboard-graphique-colonne" role="listitem"
                         aria-label="<?= e($point['cle']) ?> : <?= (int) $point['biens'] ?> bien(s), <?= (int) $point['locations'] ?> annonce(s) de location">
                        <div class="dashboard-barres">
                            <span class="dashboard-barre dashboard-barre-biens" style="height: <?= $hauteurBien ?>%" title="<?= (int) $point['biens'] ?> bien(s)"></span>
                            <span class="dashboard-barre dashboard-barre-locations" style="height: <?= $hauteurLocation ?>%" title="<?= (int) $point['locations'] ?> annonce(s) de location"></span>
                        </div>
                        <span class="dashboard-etiquette-date"><?= e($point['libelle']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</section>
