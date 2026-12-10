<?php

class ProduitController
{
    public function show(string $id): void
    {
        $produit = (new ProduitModel())->trouverDisponible((int) $id);

        if ($produit === null) {
            render('produit_detail', [
                'titre' => 'Annonce introuvable',
                'produit' => null,
            ], 404);
            return;
        }

        render('produit_detail', [
            'titre' => $produit['titre'],
            'produit' => $produit,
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

        $categorieId = (int) ($_GET['categorie'] ?? 0);

        $produitModel = new ProduitModel();

        $categories = $produitModel->categories();

        $produits = $produitModel->lister(
            $recherche,
            $categorieId
        );

        render('produit', [
            'titre' => 'Logements à louer',
            'produits' => $produits,
            'categories' => $categories,
            'recherche' => $recherche,
            'categorieSelectionnee' => $categorieId
        ]);
    }
}