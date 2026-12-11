<?php
class BienDetailController
{
    public function show(string $id): void
    {
        $retour = safeLocalReturn($_GET['retour'] ?? '/biens', '/biens');
        $biens = new BienModel();
        $bien = $biens->trouverDetail((int) $id);

        $estAdmin = currentRole() === 'admin';
        $estProprietaire = $bien !== null && (int) $bien['user_id'] === (int) $_SESSION['user']['id'];

        if ($bien === null || (!$estAdmin && !$estProprietaire)) {
            abort(404, '404', ['titre' => 'Page introuvable']);
        }

        render('bien_detail', [
            'titre'        => $bien['titre'],
            'bien'         => $bien,
            'historique'   => $biens->historique((int) $bien['id']),
            'statuts'      => BienModel::STATUTS,
            'peutModifier' => $estProprietaire,
            'estAdmin'     => $estAdmin,
            'retour'       => $retour,
        ]);
    }
}
