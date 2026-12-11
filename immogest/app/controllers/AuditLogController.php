<?php

class AuditLogController
{
    private const PAR_PAGE = 25;

    private const LIBELLES = [
        'connexion_echouee' => 'Connexion échouée',
        'bien_supprime_logiquement' => 'Bien mis à la corbeille',
        'bien_supprime_definitivement' => 'Bien supprimé définitivement',
        'bien_restaure' => 'Bien restauré',
        'produit_supprime_logiquement' => 'Annonce mise à la corbeille',
        'role_modifie' => 'Rôle modifié',
    ];

    public function index(): void
    {
        $action = $_GET['action'] ?? '';
        $action = is_string($action) && isset(self::LIBELLES[$action]) ? $action : '';

        $userIdBrut = $_GET['user_id'] ?? '';
        $userId = is_string($userIdBrut) && ctype_digit($userIdBrut) && (int) $userIdBrut > 0
            ? (string) (int) $userIdBrut
            : '';

        $dateDebut = $this->dateValide($_GET['date_debut'] ?? null);
        $dateFin = $this->dateValide($_GET['date_fin'] ?? null);
        if ($dateDebut !== '' && $dateFin !== '' && $dateDebut > $dateFin) {
            $dateFin = '';
        }

        $filtres = [
            'action' => $action,
            'user_id' => $userId,
            'date_debut' => $dateDebut,
            'date_fin' => $dateFin,
        ];

        $modele = new AuditLogModel();
        $total = $modele->compter($filtres);
        $pages = max(1, (int) ceil($total / self::PAR_PAGE));
        $pageBrute = $_GET['page'] ?? '1';
        $page = is_string($pageBrute) && ctype_digit($pageBrute) ? (int) $pageBrute : 1;
        $page = min(max(1, $page), $pages);

        render('audit_log', [
            'titre' => 'Journal des actions sensibles',
            'lignes' => $modele->lister($filtres, self::PAR_PAGE, ($page - 1) * self::PAR_PAGE),
            'filtres' => $filtres,
            'libellesActions' => self::LIBELLES,
            'utilisateurs' => (new UserModel())->all(),
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
        ]);
    }

    private function dateValide($date): string
    {
        if (!is_string($date) || preg_match('/\A\d{4}-\d{2}-\d{2}\z/D', $date) !== 1) {
            return '';
        }
        $dateParsee = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        return $dateParsee !== false && $dateParsee->format('Y-m-d') === $date ? $date : '';
    }
}
