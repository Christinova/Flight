<?php

class ProduitGestionController
{
    private function userId(): int
    {
        return (int) $_SESSION['user']['id'];
    }

    // Vérifier que le produit appartient au propriétaire connecté
    private function charger(int $id): array
    {
        $produit = (new ProduitModel())->trouverPourGestion(
            $id,
            $this->userId()
        );

        if ($produit === null) {
            abort(404, '404', [
                'titre' => 'Produit introuvable'
            ]);
        }

        return $produit;
    }

    // Afficher le formulaire de modification
    public function edit(string $id): void
    {
        $produit = $this->charger((int) $id);

        $this->afficherFormulaire(
            'Modifier le produit',
            '/produits/' . (int) $produit['id'] . '/modifier',
            $produit
        );
    }

    // Enregistrer les modifications
    public function update(string $id): void
    {
        $produit = $this->charger((int) $id);

        [$donnees, $erreurs] = $this->valider();

        $action = '/produits/' . (int) $produit['id'] . '/modifier';

        if ($erreurs) {
            $this->afficherFormulaire(
                'Modifier le produit',
                $action,
                $donnees,
                $erreurs,
                422
            );

            return;
        }

        (new ProduitModel())->modifier(
            (int) $produit['id'],
            $this->userId(),
            $donnees
        );

        flash('succes', 'Le produit a été modifié avec succès.');

        Flight::redirect('/produits');
    }

    // Afficher le formulaire
    private function afficherFormulaire(
        string $titre,
        string $action,
        array $valeurs,
        array $erreurs = [],
        int $status = 200
    ): void {
        render('produit_form', [
            'titre' => $titre,
            'action' => $action,
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
            'categories' => (new ProduitModel())->categories()
        ], $status);
    }

    // Vérifier les données du formulaire
    private function valider(): array
    {
        $lire = function (string $cle): string {
            $valeur = $_POST[$cle] ?? '';

            return is_string($valeur) ? trim($valeur) : '';
        };

        $donnees = [
            'titre' => $lire('titre'),
            'description' => $lire('description'),
            'categorie_id' => $lire('categorie_id'),
            'adresse' => $lire('adresse'),
            'ville' => $lire('ville'),
            'prix' => $lire('prix'),
            'unite_prix' => $lire('unite_prix'),
            'statut' => $lire('statut')
        ];

        $erreurs = [];

        if (mb_strlen($donnees['titre']) < 3 ||
            mb_strlen($donnees['titre']) > 150) {
            $erreurs['titre'] = 'Le titre doit contenir entre 3 et 150 caractères.';
        }

        if (mb_strlen($donnees['description']) < 10) {
            $erreurs['description'] = 'La description doit contenir au moins 10 caractères.';
        }

        $categorieId = ctype_digit($donnees['categorie_id'])
            ? (int) $donnees['categorie_id']
            : 0;

        if ($categorieId === 0 ||
            !(new ProduitModel())->categorieExiste($categorieId)) {
            $erreurs['categorie_id'] = 'Choisissez une catégorie valide.';
        }

        $prix = str_replace(',', '.', $donnees['prix']);

        if (!is_numeric($prix) || (float) $prix <= 0) {
            $erreurs['prix'] = 'Saisissez un prix valide supérieur à zéro.';
        }

        if (!in_array($donnees['unite_prix'], ['jour', 'semaine', 'mois'], true)) {
            $erreurs['unite_prix'] = 'Choisissez une unité de prix valide.';
        }

        if (!in_array($donnees['statut'], [
            'disponible',
            'reserve',
            'loue',
            'indisponible'
        ], true)) {
            $erreurs['statut'] = 'Choisissez un statut valide.';
        }

        $donnees['categorie_id'] = $categorieId;
        $donnees['prix'] = is_numeric($prix) ? (float) $prix : 0;

        return [$donnees, $erreurs];
    }

    // Demander confirmation avant suppression
    public function confirmerSuppression(string $id): void
    {
        $produit = $this->charger((int) $id);

        render('produit_confirmation', [
            'titre' => 'Supprimer ce produit ?',
            'produit' => $produit,
            'action' => '/produits/' . (int) $produit['id'] . '/supprimer'
        ]);
    }

    // Supprimer le produit
    public function supprimer(string $id): void
    {
        $titre = (new ProduitModel())->mettreALaCorbeille(
            (int) $id,
            $this->userId()
        );

        if ($titre === null) {
            abort(404, '404', [
                'titre' => 'Produit introuvable'
            ]);
        }

        flash('succes', 'Le produit « ' . $titre . ' » a été mis à la corbeille.');

        Flight::redirect('/produits');
    }
}