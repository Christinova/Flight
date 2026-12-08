<?php

class ProduitController
{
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

        render('produits', [
            'titre' => 'Tous les produits',
            'produits' => $produits,
            'categories' => $categories,
            'recherche' => $recherche,
            'categorieSelectionnee' => $categorieId
        ]);
    }
}