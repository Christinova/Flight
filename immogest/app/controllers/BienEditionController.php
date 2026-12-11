<?php

class BienEditionController
{
    public function create(): void
    {
        $this->afficherFormulaire(
            'Ajouter un bien',
            '/biens',
            '/biens',
            ['titre' => '', 'type_id' => '', 'adresse' => '', 'ville' => '', 'surface' => '', 'prix' => '', 'statut' => 'disponible'],
            [],
            bin2hex(random_bytes(32))
        );
    }

    public function edit(string $id): void
    {
        $bien = $this->bienModifiable((int) $id);
        if ($bien === null) {
            $this->notFound();
            return;
        }

        $this->afficherFormulaire(
            'Modifier un bien',
            '/biens/' . (int) $id . '/modifier',
            '/biens/' . (int) $id,
            [
                'titre' => (string) $bien['titre'],
                'type_id' => (string) $bien['type_id'],
                'adresse' => (string) $bien['adresse'],
                'ville' => (string) $bien['ville'],
                'surface' => (string) $bien['surface'],
                'prix' => (string) $bien['prix'],
                'statut' => (string) $bien['statut'],
            ],
            []
        );
    }

    public function store(): void
    {
        [$valeurs, $donnees, $erreurs] = $this->lireEtValider();
        $requestKey = $_POST['_request_key'] ?? '';
        if (!is_string($requestKey) || !IdempotencyModel::cleValide($requestKey)) {
            $requestKey = bin2hex(random_bytes(32));
            $erreurs['_request_key'] = 'Le formulaire a expiré. Vérifiez les informations puis réessayez.';
        }

        if ($erreurs !== []) {
            $this->afficherFormulaire('Ajouter un bien', '/biens', '/biens', $valeurs, $erreurs, $requestKey, 422);
            return;
        }

        $userId = (int) $_SESSION['user']['id'];
        $id = (new BienModel())->creer($donnees, $userId, $requestKey);
        flash('succes', 'Nouveau bien ajouté.');
        Flight::redirect('/biens/' . $id, 303);
    }

    public function update(string $id): void
    {
        $id = (int) $id;
        $bien = $this->bienModifiable($id);
        if ($bien === null) {
            $this->notFound();
            return;
        }

        [$valeurs, $donnees, $erreurs] = $this->lireEtValider();
        if ($erreurs !== []) {
            $this->afficherFormulaire(
                'Modifier un bien',
                '/biens/' . $id . '/modifier',
                '/biens/' . $id,
                $valeurs,
                $erreurs,
                null,
                422
            );
            return;
        }

        if (!(new BienModel())->modifier($id, (int) $_SESSION['user']['id'], $donnees)) {
            $this->notFound();
            return;
        }
        flash('succes', 'Bien mis à jour.');
        Flight::redirect('/biens/' . $id, 303);
    }

    private function afficherFormulaire(
        string $titre,
        string $action,
        string $retour,
        array $valeurs,
        array $erreurs,
        ?string $requestKey = null,
        int $status = 200
    ): void {
        render('bien_form', [
            'titre' => $titre,
            'action' => $action,
            'retour' => $retour,
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
            'types' => (new BienModel())->types(),
            'statuts' => BienModel::STATUTS,
            'requestKey' => $requestKey,
        ], $status);
    }

    private function lireEtValider(): array
    {
        $lire = static function (string $cle): string {
            $valeur = $_POST[$cle] ?? '';
            return is_string($valeur) ? trim($valeur) : '';
        };
        $valeurs = [
            'titre' => $lire('titre'),
            'type_id' => $lire('type_id'),
            'adresse' => $lire('adresse'),
            'ville' => $lire('ville'),
            'surface' => $lire('surface'),
            'prix' => $lire('prix'),
            'statut' => $lire('statut'),
        ];
        $erreurs = [];
        if (mb_strlen($valeurs['titre']) < 3 || mb_strlen($valeurs['titre']) > 150) {
            $erreurs['titre'] = 'Le titre doit contenir entre 3 et 150 caractères.';
        }

        $typeId = ctype_digit($valeurs['type_id']) ? (int) $valeurs['type_id'] : 0;
        $modele = new BienModel();
        if ($typeId === 0 || !$modele->typeExiste($typeId)) {
            $erreurs['type_id'] = 'Choisissez un type de bien dans la liste.';
        }
        if (mb_strlen($valeurs['adresse']) < 5 || mb_strlen($valeurs['adresse']) > 200) {
            $erreurs['adresse'] = 'L’adresse doit contenir entre 5 et 200 caractères.';
        }
        if (mb_strlen($valeurs['ville']) < 2 || mb_strlen($valeurs['ville']) > 100) {
            $erreurs['ville'] = 'La ville doit contenir entre 2 et 100 caractères.';
        }

        $surface = $this->nombre($valeurs['surface']);
        if ($surface === null || $surface < 1 || $surface > 100000) {
            $erreurs['surface'] = 'La surface doit être comprise entre 1 et 100 000 m².';
        }
        $prix = $this->nombre($valeurs['prix']);
        if ($prix === null || $prix <= 0 || $prix > 10000000000) {
            $erreurs['prix'] = 'Le prix doit être supérieur à 0 et inférieur à 10 milliards.';
        }
        if (!isset(BienModel::STATUTS[$valeurs['statut']])) {
            $erreurs['statut'] = 'Choisissez un statut valide.';
        }

        return [
            $valeurs,
            [
                'titre' => $valeurs['titre'],
                'type_id' => $typeId,
                'adresse' => $valeurs['adresse'],
                'ville' => $valeurs['ville'],
                'surface' => $surface,
                'prix' => $prix,
                'statut' => $valeurs['statut'],
            ],
            $erreurs,
        ];
    }

    private function bienModifiable(int $id): ?array
    {
        $bien = (new BienModel())->trouverDetail($id);
        if (
            $bien === null
            || (int) $bien['user_id'] !== (int) $_SESSION['user']['id']
        ) {
            return null;
        }
        return $bien;
    }

    private function nombre(string $brut): ?float
    {
        $brut = str_replace([' ', "\u{00A0}", "\u{202F}"], '', $brut);
        $brut = str_replace(',', '.', $brut);
        return preg_match('/^\d+(\.\d{1,2})?$/', $brut) ? (float) $brut : null;
    }

    private function notFound(): void
    {
        render('404', ['titre' => 'Bien introuvable'], 404);
    }
}
