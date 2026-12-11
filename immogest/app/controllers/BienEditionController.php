<?php
class BienEditionController
{
    public function create(): void
    {
        $data = [
            'titre' => '',
            'type_id' => '',
            'statut' => 'disponible',
            'prix' => '',
            'surface' => '',
            'adresse' => '',
            'ville' => '',
            'description' => '',
        ];

        if ($id !== null) {
            $data = $this->findEditableBien($id);
            if ($data === null) {
                $this->notFound();
                return;
            }
        }

        Flight::render('pages/bien_form', [
            'titre' => $id === null ? 'Ajouter un bien' : 'Modifier un bien',
            'bien' => $data,
            'types' => BienModel::types(),
            'errors' => [],
            'csrfToken' => $this->csrfToken(),
            'action' => $id === null ? '/biens/nouveau' : '/biens/' . $id . '/modifier',
        ]);
    }

    public function store(): void
    {
        $postedToken = $_POST['_csrf_token'] ?? null;
        if (
            !is_string($postedToken)
            || !isset($_SESSION['_csrf_token'])
            || !hash_equals($_SESSION['_csrf_token'], $postedToken)
        ) {
            Flight::response()->status(403);
            Flight::render('pages/403', ['titre' => 'Accès refusé']);
            return;
        }

        if ($id !== null && $this->findEditableBien($id) === null) {
            $this->notFound();
            return;
        }

        $data = [
            'titre' => $this->postedString('titre'),
            'type_id' => $this->postedString('type_id'),
            'statut' => $this->postedString('statut'),
            'prix' => $this->postedString('prix'),
            'surface' => $this->postedString('surface'),
            'adresse' => $this->postedString('adresse'),
            'ville' => $this->postedString('ville'),
            'description' => $this->postedString('description'),
        ];
        $errors = [];
        $data['titre'] = trim($data['titre']);
        $data['adresse'] = trim($data['adresse']);
        $data['ville'] = trim($data['ville']);
        $data['description'] = trim($data['description']);

        if ($data['titre'] === '' || strlen($data['titre']) > 150) {
            $errors[] = 'Le titre est obligatoire et ne doit pas dépasser 150 caractères.';
        }

        $typeId = filter_var($data['type_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $knownTypeIds = array_map('intval', array_column(BienModel::types(), 'id'));
        if ($typeId === false || !in_array($typeId, $knownTypeIds, true)) {
            $errors[] = 'Veuillez choisir un type de bien valide.';
        }

        if (!in_array($data['statut'], self::STATUSES, true)) {
            $errors[] = 'Veuillez choisir un statut valide.';
        }

        $price = $this->positiveNumber($data['prix']);
        if ($price === null) {
            $errors[] = 'Le prix doit être un nombre supérieur à zéro.';
        }

        $surface = null;
        if ($data['surface'] !== '') {
            $surface = $this->positiveNumber($data['surface']);
            if ($surface === null) {
                $errors[] = 'La surface doit être vide ou un nombre supérieur à zéro.';
            }
        }

        if (strlen($data['adresse']) > 255 || strlen($data['ville']) > 120) {
            $errors[] = 'L’adresse ne doit pas dépasser 255 caractères et la ville 120 caractères.';
        }
        if (strlen($data['description']) > 5000) {
            $errors[] = 'La description ne doit pas dépasser 5 000 caractères.';
        }

        if ($errors !== []) {
            Flight::response()->status(422);
            Flight::render('pages/bien_form', [
                'titre' => $id === null ? 'Ajouter un bien' : 'Modifier un bien',
                'bien' => $data,
                'types' => BienModel::types(),
                'errors' => $errors,
                'csrfToken' => $this->csrfToken(),
                'action' => $id === null ? '/biens/nouveau' : '/biens/' . $id . '/modifier',
            ]);
            return;
        }

        $bienData = [
            'type_id' => $typeId,
            'titre' => $data['titre'],
            'description' => $data['description'] === '' ? null : $data['description'],
            'statut' => $data['statut'],
            'prix' => $price,
            'surface' => $surface,
            'adresse' => $data['adresse'] === '' ? null : $data['adresse'],
            'ville' => $data['ville'] === '' ? null : $data['ville'],
        ];
        $userId = (int) $_SESSION['user']['id'];
        $isAdmin = ($_SESSION['user']['role'] ?? '') === 'admin';

        if ($id === null) {
            $id = BienModel::create($bienData, $userId);
            setFlash('success', 'Nouveau bien ajouté.');
        } elseif (BienModel::update($id, $bienData, $userId, $isAdmin)) {
            setFlash('success', 'Bien mis à jour avec succès.');
        } else {
            $this->notFound();
            return;
        }

        unset($_SESSION['_csrf_token']);
        Flight::redirect('/biens/' . $id, 303);
    }

    private function findEditableBien(int $id): ?array
    {
        return BienModel::findForEdit(
            $id,
            (int) $_SESSION['user']['id'],
            ($_SESSION['user']['role'] ?? '') === 'admin'
        );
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
