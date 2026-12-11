<?php

require_once __DIR__ . '/../models/OrderModel.php';

class OrderController
{
    private const STATUS_LABELS = [
        'draft' => 'Brouillon',
        'validated' => 'Validée',
        'delivered' => 'Livrée',
        'cancelled' => 'Annulée',
    ];

    private const SORTS = ['id', 'client', 'statut', 'total', 'date'];

    public function index(): void
    {
        $userId = (int) $_SESSION['user']['id'];
        $isAdmin = ($_SESSION['user']['role'] ?? '') === 'admin';
        $rechercheBrute = $_GET['q'] ?? '';
        $recherche = is_string($rechercheBrute) ? trim(mb_substr($rechercheBrute, 0, 80)) : '';
        $statutBrut = $_GET['statut'] ?? '';
        $statut = is_string($statutBrut) && isset(self::STATUS_LABELS[$statutBrut]) ? $statutBrut : '';
        $triBrut = $_GET['tri'] ?? 'date';
        $tri = is_string($triBrut) && in_array($triBrut, self::SORTS, true) ? $triBrut : 'date';
        $sensBrut = $_GET['sens'] ?? 'desc';
        $sens = is_string($sensBrut) && strtolower($sensBrut) === 'asc' ? 'asc' : 'desc';

        render('orders', [
            'titre' => 'Commandes',
            'orders' => OrderModel::getByUser($userId, $isAdmin, $recherche, $statut, $tri, $sens),
            'statusLabels' => self::STATUS_LABELS,
            'userId' => $userId,
            'isAdmin' => $isAdmin,
            'csrfToken' => $this->csrfToken(),
            'filtres' => ['q' => $recherche, 'statut' => $statut, 'tri' => $tri, 'sens' => $sens],
        ]);
    }

    public function show(string $id): void
    {
        $id = (int) $id;
        $userId = (int) $_SESSION['user']['id'];
        $isAdmin = ($_SESSION['user']['role'] ?? '') === 'admin';
        $order = OrderModel::findById($id, $userId, $isAdmin);

        if ($order === null) {
            $this->notFound();
            return;
        }

        $isOwner = (int) $order['user_id'] === $userId;
        render('order_detail', [
            'titre' => 'Commande #' . $order['id'],
            'order' => $order,
            'lines' => OrderModel::getLines($id),
            'statusHistory' => OrderModel::getStatusHistory($id),
            'canEdit' => $isOwner && $order['status'] === 'draft',
            'isAdmin' => $isAdmin,
            'nextStatuses' => OrderModel::availableStatusTransitions($order['status']),
            'statusLabels' => self::STATUS_LABELS,
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    public function form(): void
    {
        $userId = (int) $_SESSION['user']['id'];
        $isAdmin = ($_SESSION['user']['role'] ?? '') === 'admin';

        $this->renderForm(
            'Nouvelle commande',
            '/commandes/nouveau',
            OrderModel::getAvailableBiens($userId, $isAdmin),
            [],
            []
        );
    }

    public function store(): void
    {
        if (!$this->hasValidCsrfToken()) {
            Flight::halt(403, 'Jeton CSRF invalide.');
        }

        [$lines, $errors] = $this->parseLines(false);
        $userId = (int) $_SESSION['user']['id'];
        $isAdmin = ($_SESSION['user']['role'] ?? '') === 'admin';
        $available = OrderModel::getAvailableBiens($userId, $isAdmin);
        $errors = array_merge($errors, $this->validateSelectedBiens($lines, $available));

        if ($errors !== []) {
            $this->renderForm('Nouvelle commande', '/commandes/nouveau', $available, $lines, $errors);
            return;
        }

        try {
            OrderModel::create($userId, $isAdmin, $lines);
        } catch (InvalidArgumentException) {
            flash('erreur', 'Une des lignes de commande n’est plus valide.');
            Flight::redirect('/commandes/nouveau', 303);
            return;
        }
        unset($_SESSION['_csrf_token']);
        flash('succes', 'Commande créée avec ' . count($lines) . ' ligne(s).');
        Flight::redirect('/commandes', 303);
    }

    public function edit(string $id): void
    {
        $id = (int) $id;
        $userId = (int) $_SESSION['user']['id'];
        $isAdmin = ($_SESSION['user']['role'] ?? '') === 'admin';
        $order = OrderModel::findById($id, $userId, false);

        if ($order === null) {
            $this->notFound();
            return;
        }
        if ($order['status'] !== 'draft') {
            flash('erreur', 'Seules les commandes en brouillon peuvent être modifiées.');
            Flight::redirect('/commandes/' . $id, 303);
            return;
        }

        $lines = OrderModel::getLines($id);
        $includeBienIds = array_column($lines, 'bien_id');
        $this->renderForm(
            'Modifier la commande #' . $id,
            '/commandes/' . $id . '/modifier',
            OrderModel::getAvailableBiens($userId, $isAdmin, $includeBienIds),
            $lines,
            []
        );
    }

    public function update(string $id): void
    {
        $id = (int) $id;
        if (!$this->hasValidCsrfToken()) {
            Flight::halt(403, 'Jeton CSRF invalide.');
        }

        $userId = (int) $_SESSION['user']['id'];
        $isAdmin = ($_SESSION['user']['role'] ?? '') === 'admin';
        $order = OrderModel::findById($id, $userId, false);
        if ($order === null) {
            $this->notFound();
            return;
        }
        if ($order['status'] !== 'draft') {
            flash('erreur', 'Seules les commandes en brouillon peuvent être modifiées.');
            Flight::redirect('/commandes/' . $id, 303);
            return;
        }

        [$lines, $errors] = $this->parseLines(true);
        $includeBienIds = array_column(OrderModel::getLines($id), 'bien_id');
        $available = OrderModel::getAvailableBiens($userId, $isAdmin, $includeBienIds);
        $errors = array_merge($errors, $this->validateSelectedBiens($lines, $available));

        if ($errors !== []) {
            $this->renderForm(
                'Modifier la commande #' . $id,
                '/commandes/' . $id . '/modifier',
                $available,
                $lines,
                $errors
            );
            return;
        }

        try {
            $updated = OrderModel::updateLines($id, $userId, $isAdmin, $lines);
        } catch (InvalidArgumentException) {
            flash('erreur', 'Une des lignes de commande n’est plus valide.');
            Flight::redirect('/commandes/' . $id . '/modifier', 303);
            return;
        }
        if (!$updated) {
            flash('erreur', 'La commande n’est plus modifiable.');
            Flight::redirect('/commandes/' . $id, 303);
            return;
        }

        unset($_SESSION['_csrf_token']);
        flash('succes', 'Commande mise à jour.');
        Flight::redirect('/commandes/' . $id, 303);
    }

    public function changeStatus(string $id): void
    {
        $id = (int) $id;
        if (!$this->hasValidCsrfToken()) {
            Flight::halt(403, 'Jeton CSRF invalide.');
        }

        $newStatus = $_POST['status'] ?? null;
        if (
            !is_string($newStatus)
            || !in_array($newStatus, ['validated', 'delivered', 'cancelled'], true)
            || !OrderModel::changeStatus($id, $newStatus, (int) $_SESSION['user']['id'])
        ) {
            flash('erreur', 'Ce changement de statut n’est pas autorisé.');
            Flight::redirect('/commandes/' . $id, 303);
            return;
        }

        unset($_SESSION['_csrf_token']);
        flash('succes', 'Le statut de la commande a été mis à jour.');
        Flight::redirect('/commandes/' . $id, 303);
    }

    private function parseLines(bool $includeLineIds): array
    {
        $bienIds = $_POST['bien_id'] ?? [];
        $quantities = $_POST['quantity'] ?? [];
        $lineIds = $includeLineIds ? ($_POST['line_id'] ?? []) : [];
        if (!is_array($bienIds) || !is_array($quantities) || !is_array($lineIds)) {
            return [[], ['Les lignes de commande sont invalides.']];
        }

        $lines = [];
        $errors = [];
        foreach ($bienIds as $index => $bienId) {
            $lineId = $includeLineIds ? ($lineIds[$index] ?? '') : '';
            if ($bienId === '') {
                continue;
            }

            $quantity = $quantities[$index] ?? null;
            if (
                (!is_string($bienId) && !is_int($bienId))
                || (!is_string($quantity) && !is_int($quantity))
                || (!is_string($lineId) && !is_int($lineId))
            ) {
                $errors[] = 'Chaque ligne doit contenir un bien et une quantité valide.';
                continue;
            }

            $parsedBienId = filter_var($bienId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $parsedQuantity = filter_var($quantity, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $parsedLineId = $lineId === ''
                ? null
                : filter_var($lineId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if (
                $parsedBienId === false
                || $parsedQuantity === false
                || ($parsedLineId !== null && $parsedLineId === false)
            ) {
                $errors[] = 'Chaque ligne doit contenir un bien et une quantité valide.';
                continue;
            }

            $lines[] = [
                'line_id' => $parsedLineId,
                'bien_id' => $parsedBienId,
                'quantity' => $parsedQuantity,
            ];
        }

        if ($lines === []) {
            $errors[] = 'Ajoutez au moins une ligne à la commande.';
        } elseif (count($lines) > OrderModel::MAX_LINES) {
            $errors[] = 'Une commande ne peut pas dépasser trois lignes.';
        }

        return [$lines, array_values(array_unique($errors))];
    }

    private function validateSelectedBiens(array $lines, array $available): array
    {
        $availableIds = array_map('intval', array_column($available, 'id'));
        foreach ($lines as $line) {
            if (!in_array($line['bien_id'], $availableIds, true)) {
                return ['Un bien sélectionné n’est pas disponible pour cette commande.'];
            }
        }
        return [];
    }

    private function renderForm(
        string $title,
        string $action,
        array $biens,
        array $lines,
        array $errors
    ): void {
        render('order_form', [
            'titre' => $title,
            'action' => $action,
            'biens' => $biens,
            'csrfToken' => $this->csrfToken(),
            'errors' => $errors,
            'lines' => $lines,
        ]);
    }

    private function hasValidCsrfToken(): bool
    {
        $postedToken = $_POST['_csrf_token'] ?? null;
        return is_string($postedToken)
            && isset($_SESSION['_csrf_token'])
            && hash_equals($_SESSION['_csrf_token'], $postedToken);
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
        render('order_404', ['titre' => 'Commande introuvable'], 404);
    }
}
