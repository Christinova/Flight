<?php

require_once __DIR__ . '/../models/BienModel.php';

class BienEditionController
{
    private const STATUSES = ['disponible', 'reserve', 'vendu'];

    public function form(?int $id = null): void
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

    public function save(?int $id = null): void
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

    private function postedString(string $field): string
    {
        return isset($_POST[$field]) && is_string($_POST[$field]) ? $_POST[$field] : '';
    }

    private function positiveNumber(string $value): ?float
    {
        if ($value === '' || !is_numeric($value)) {
            return null;
        }

        $number = (float) $value;
        return is_finite($number) && $number > 0 ? $number : null;
    }

    private function csrfToken(): string
    {
        if (!isset($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['_csrf_token'];
    }

    private function notFound(): void
    {
        Flight::response()->status(404);
        Flight::render('pages/404', ['titre' => 'Bien introuvable']);
    }
}