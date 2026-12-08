<?php

require_once __DIR__ . '/../models/BienModel.php';

class BienController
{
    private const ITEMS_PER_PAGE = 10;
    private const STATUSES = ['disponible', 'reserve', 'vendu'];
    private const SORTS = ['titre', 'type', 'ville', 'statut', 'surface', 'prix', 'created_at'];

    public function index(): void
    {
        $invalid = false;
        $filters = [
            'q' => '',
            'type_id' => null,
            'statut' => '',
        ];

        if (array_key_exists('q', $_GET)) {
            if (!is_string($_GET['q']) || strlen($_GET['q']) > 120) {
                $invalid = true;
            } else {
                $filters['q'] = trim($_GET['q']);
            }
        }

        $types = BienModel::types();
        if (array_key_exists('type', $_GET) && $_GET['type'] !== '') {
            $typeId = is_string($_GET['type'])
                ? filter_var($_GET['type'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
                : false;
            $knownTypeIds = array_map('intval', array_column($types, 'id'));
            if ($typeId === false || !in_array($typeId, $knownTypeIds, true)) {
                $invalid = true;
            } else {
                $filters['type_id'] = $typeId;
            }
        }

        if (array_key_exists('statut', $_GET) && $_GET['statut'] !== '') {
            if (!is_string($_GET['statut']) || !in_array($_GET['statut'], self::STATUSES, true)) {
                $invalid = true;
            } else {
                $filters['statut'] = $_GET['statut'];
            }
        }

        $sort = $_GET['tri'] ?? 'created_at';
        if (!is_string($sort) || !in_array($sort, self::SORTS, true)) {
            $sort = 'created_at';
            $invalid = true;
        }

        $direction = $_GET['sens'] ?? 'desc';
        if (!is_string($direction) || !in_array(strtolower($direction), ['asc', 'desc'], true)) {
            $direction = 'desc';
            $invalid = true;
        } else {
            $direction = strtolower($direction);
        }

        $page = 1;
        if (array_key_exists('page', $_GET)) {
            $parsedPage = is_string($_GET['page'])
                ? filter_var($_GET['page'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
                : false;
            if ($parsedPage === false) {
                $invalid = true;
            } else {
                $page = $parsedPage;
            }
        }

        if ($invalid) {
            setFlash('warning', 'Certains paramètres invalides ont été ignorés.');
        }

        $userId = (int) $_SESSION['user']['id'];
        $isAdmin = $_SESSION['user']['role'] === 'admin';
        $total = BienModel::count($filters, $userId, $isAdmin);
        $totalPages = max(1, (int) ceil($total / self::ITEMS_PER_PAGE));
        if ($page > $totalPages) {
            $page = $totalPages;
        }

        $unfilteredTotal = $filters['q'] === '' && $filters['type_id'] === null && $filters['statut'] === ''
            ? $total
            : BienModel::count(['q' => '', 'type_id' => null, 'statut' => ''], $userId, $isAdmin);
        $biens = BienModel::getAll(
            $filters,
            $userId,
            $isAdmin,
            $sort,
            $direction,
            self::ITEMS_PER_PAGE,
            ($page - 1) * self::ITEMS_PER_PAGE
        );

        Flight::render('pages/biens', [
            'titre' => 'Liste des biens',
            'biens' => $biens,
            'types' => $types,
            'filters' => $filters,
            'selectedType' => $filters['type_id'],
            'sort' => $sort,
            'direction' => $direction,
            'page' => $page,
            'total' => $total,
            'totalPages' => $totalPages,
            'unfilteredTotal' => $unfilteredTotal,
        ]);
    }
}
