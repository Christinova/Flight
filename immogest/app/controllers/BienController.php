<?php
class BienController
{
    private const PAR_PAGE = 10;

    private function param(string $nom): string
    {
        $valeur = $_GET[$nom] ?? '';
        return is_string($valeur) ? trim($valeur) : '';
    }

    public function index(): void
    {
        $f = [
            'q'      => mb_substr($this->param('q'), 0, 100),
            'type'   => max(0, (int) $this->param('type')),
            'statut' => $this->param('statut'),
            'tri'    => $this->param('tri') ?: 'date',
            'sens'   => $this->param('sens') ?: 'desc',
        ];

        if (!isset(BienModel::STATUTS[$f['statut']])) {
            $f['statut'] = '';
        }
        if (!isset(BienModel::TRIS[$f['tri']])) {
            $f['tri'] = 'date';
        }
        if (!in_array($f['sens'], ['asc', 'desc'], true)) {
            $f['sens'] = 'desc';
        }

        $estAdmin = currentRole() === 'admin';
        $userId = $estAdmin ? null : (int) $_SESSION['user']['id'];

        $biens = new BienModel();
        $total = $biens->compter($f, $userId);
        $pages = max(1, (int) ceil($total / self::PAR_PAGE));
        $page = min(max(1, (int) $this->param('page')), $pages);
        $f['page'] = $page;

        render('biens', [
            'titre'    => $estAdmin ? 'Tous les biens' : 'Mes biens',
            'liste'    => $biens->lister($f, $userId, $page, self::PAR_PAGE),
            'f'        => $f,
            'total'    => $total,
            'page'     => $page,
            'pages'    => $pages,
            'types'    => $biens->types(),
            'statuts'  => BienModel::STATUTS,
            'estAdmin' => $estAdmin,
        ]);
    }
}
