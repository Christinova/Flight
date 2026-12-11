<?php

class ProduitController
{
    public function show(string $id): void
    {
        $retour = safeLocalReturn($_GET['retour'] ?? '/produits', '/produits');
        $produit = (new ProduitModel())->trouverDisponible((int) $id);

        if ($produit === null) {
            render('produit_detail', [
                'titre' => 'Annonce introuvable',
                'produit' => null,
                'retour' => $retour,
            ], 404);
            return;
        }

        render('produit_detail', [
            'titre' => $produit['titre'],
            'produit' => $produit,
            'retour' => $retour,
        ]);
    }

    public function index(): void
    {
        $recherche = $_GET['q'] ?? '';

        if (!is_string($recherche)) {
            $recherche = '';
        }

        $recherche = trim($recherche);
        $recherche = mb_substr($recherche, 0, 100);

        $categorieBrute = $_GET['categorie'] ?? '0';
        $categorieId = is_string($categorieBrute) && ctype_digit($categorieBrute)
            ? (int) $categorieBrute
            : 0;
        $filtreStockBas = ($_GET['stock_bas'] ?? '') === '1';

        $produitModel = new ProduitModel();

        $categories = $produitModel->categories();
        $idsCategories = array_map('intval', array_column($categories, 'id'));
        if ($categorieId !== 0 && !in_array($categorieId, $idsCategories, true)) {
            $categorieId = 0;
        }

        $produits = $produitModel->lister(
            $recherche,
            $categorieId,
            $filtreStockBas
        );

        render('produit', [
            'titre' => 'Logements à louer',
            'produits' => $produits,
            'categories' => $categories,
            'recherche' => $recherche,
            'categorieSelectionnee' => $categorieId,
            'filtreStockBas' => $filtreStockBas,
        ]);
    }
}
