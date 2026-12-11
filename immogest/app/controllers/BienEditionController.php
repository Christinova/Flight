<?php
class BienEditionController
{
    public function create(): void
    {
        $retour = safeLocalReturn($_GET['retour'] ?? '/biens', '/biens');
        $this->afficher('Ajouter un bien', '/biens', ['statut' => 'disponible'], [], null, 200, $retour);
    }

    public function store(): void
    {
        $retour = safeLocalReturn($_POST['retour'] ?? '/biens', '/biens');
        [$valeurs, $donnees, $erreurs] = $this->lireEtValider();

        if ($erreurs) {
            $this->afficher('Ajouter un bien', '/biens', $valeurs, $erreurs, null, 422, $retour);
            return;
        }

        (new BienModel())->creer($donnees, (int) $_SESSION['user']['id']);

        flash('succes', 'Le bien « ' . $donnees['titre'] . ' » a été ajouté.');
        Flight::redirect($retour);
    }

    public function edit(string $id): void
    {
        $bien = $this->bienDuUtilisateur((int) $id);
        $retour = safeLocalReturn($_GET['retour'] ?? '/biens', '/biens');

        $this->afficher(
            'Modifier le bien',
            '/biens/' . (int) $bien['id'] . '/modifier',
            [
                'titre'   => $bien['titre'],
                'type_id' => (string) $bien['type_id'],
                'adresse' => $bien['adresse'],
                'ville'   => $bien['ville'],
                'surface' => $this->formater((float) $bien['surface']),
                'prix'    => $this->formater((float) $bien['prix']),
                'statut'  => $bien['statut'],
            ],
            [],
            (int) $bien['id'],
            200,
            $retour
        );
    }

    public function update(string $id): void
    {
        $bien = $this->bienDuUtilisateur((int) $id);
        $action = '/biens/' . (int) $bien['id'] . '/modifier';
        $retour = safeLocalReturn($_POST['retour'] ?? '/biens', '/biens');

        [$valeurs, $donnees, $erreurs] = $this->lireEtValider();

        if ($erreurs) {
            $this->afficher('Modifier le bien', $action, $valeurs, $erreurs, (int) $bien['id'], 422, $retour);
            return;
        }

        (new BienModel())->modifier((int) $bien['id'], (int) $_SESSION['user']['id'], $donnees);

        flash('succes', 'Le bien « ' . $donnees['titre'] . ' » a été modifié.');
        Flight::redirect($retour);
    }

    private function bienDuUtilisateur(int $id): array
    {
        $bien = (new BienModel())->trouver($id);

        if ($bien === null || (int) $bien['user_id'] !== (int) $_SESSION['user']['id']) {
            abort(404, '404', ['titre' => 'Page introuvable']);
        }
        return $bien;
    }

    private function afficher(string $titre, string $action, array $valeurs, array $erreurs, ?int $bienId, int $status = 200, string $retour = '/biens'): void
    {
        render('bien_form', [
            'titre'   => $titre,
            'action'  => $action,
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
            'bienId'  => $bienId,
            'retour'  => $retour,
            'types'   => (new BienModel())->types(),
            'statuts' => BienModel::STATUTS,
        ], $status);
    }

    private function formater(float $n): string
    {
        return rtrim(rtrim(number_format($n, 2, '.', ''), '0'), '.');
    }

    private function nombre(string $brut): ?float
    {
        $brut = str_replace([' ', "\u{00A0}", "\u{202F}"], '', $brut);
        $brut = str_replace(',', '.', $brut);

        if (!preg_match('/^\d+(\.\d{1,2})?$/', $brut)) {
            return null;
        }
        return (float) $brut;
    }

    private function lireEtValider(): array
    {
        $lire = function (string $cle): string {
            $v = $_POST[$cle] ?? '';
            return is_string($v) ? trim($v) : '';
        };

        $valeurs = [
            'titre'   => $lire('titre'),
            'type_id' => $lire('type_id'),
            'adresse' => $lire('adresse'),
            'ville'   => $lire('ville'),
            'surface' => $lire('surface'),
            'prix'    => $lire('prix'),
            'statut'  => $lire('statut'),
        ];

        $biens = new BienModel();
        $erreurs = [];

        $n = mb_strlen($valeurs['titre']);
        if ($n < 3 || $n > 150) {
            $erreurs['titre'] = 'Le titre doit contenir entre 3 et 150 caractères.';
        }

        $typeId = ctype_digit($valeurs['type_id']) ? (int) $valeurs['type_id'] : 0;
        if ($typeId === 0 || !$biens->typeExiste($typeId)) {
            $erreurs['type_id'] = 'Choisissez un type de bien dans la liste.';
        }

        $n = mb_strlen($valeurs['adresse']);
        if ($n < 5 || $n > 200) {
            $erreurs['adresse'] = 'L\'adresse doit contenir entre 5 et 200 caractères.';
        }

        $n = mb_strlen($valeurs['ville']);
        if ($n < 2 || $n > 100) {
            $erreurs['ville'] = 'La ville doit contenir entre 2 et 100 caractères.';
        }

        $surface = $this->nombre($valeurs['surface']);
        if ($surface === null) {
            $erreurs['surface'] = 'Saisissez une surface valide, par exemple 85 ou 85,5.';
        } elseif ($surface < 1 || $surface > 100000) {
            $erreurs['surface'] = 'La surface doit être comprise entre 1 et 100 000 m².';
        }

        $prix = $this->nombre($valeurs['prix']);
        if ($prix === null) {
            $erreurs['prix'] = 'Saisissez un prix valide, par exemple 150000.';
        } elseif ($prix <= 0 || $prix > 10000000000) {
            $erreurs['prix'] = 'Le prix doit être supérieur à 0 et inférieur à 10 milliards.';
        }

        if (!isset(BienModel::STATUTS[$valeurs['statut']])) {
            $erreurs['statut'] = 'Choisissez un statut dans la liste.';
        }

        $donnees = [
            'titre'   => $valeurs['titre'],
            'type_id' => $typeId,
            'adresse' => $valeurs['adresse'],
            'ville'   => $valeurs['ville'],
            'surface' => $surface,
            'prix'    => $prix,
            'statut'  => $valeurs['statut'],
        ];

        return [$valeurs, $donnees, $erreurs];
    }
}
