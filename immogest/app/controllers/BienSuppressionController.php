<?php
class BienSuppressionController
{
    private function userId(): int
    {
        return (int) $_SESSION['user']['id'];
    }

    private function charger(int $id, bool $dansCorbeille): array
    {
        $bien = (new BienModel())->trouverPourSuppression($id, $this->userId(), $dansCorbeille);
        if ($bien === null) {
            abort(404, '404', ['titre' => 'Page introuvable']);
        }
        return $bien;
    }

    public function confirmer(string $id): void
    {
        $bien = $this->charger((int) $id, false);
        $retour = safeLocalReturn($_GET['retour'] ?? '/biens', '/biens');
        render('bien_confirmation', [
            'titre'  => 'Mettre ce bien à la corbeille ?',
            'bien'   => $bien,
            'mode'   => 'corbeille',
            'action' => '/biens/' . (int) $bien['id'] . '/supprimer',
            'retour' => '/biens/' . (int) $bien['id'] . '?retour=' . rawurlencode($retour),
            'retourListe' => $retour,
        ]);
    }

    public function supprimer(string $id): void
    {
        $retour = safeLocalReturn($_POST['retour'] ?? '/biens', '/biens');
        $titre = (new BienModel())->mettreALaCorbeille((int) $id, $this->userId());
        if ($titre === null) {
            abort(404, '404', ['titre' => 'Page introuvable']);
        }
        flash('succes', 'Le bien « ' . $titre . ' » a été mis à la corbeille. Vous pouvez le restaurer depuis la corbeille.');
        Flight::redirect($retour);
    }

    public function corbeille(): void
    {
        $biens = new BienModel();
        render('corbeille', [
            'titre' => 'Corbeille',
            'liste' => $biens->corbeille($this->userId()),
            'total' => $biens->compterCorbeille($this->userId()),
        ]);
    }

    public function restaurer(string $id): void
    {
        $titre = (new BienModel())->restaurer((int) $id, $this->userId());
        if ($titre === null) {
            abort(404, '404', ['titre' => 'Page introuvable']);
        }
        flash('succes', 'Le bien « ' . $titre . ' » a été restauré.');
        Flight::redirect('/corbeille');
    }

    public function confirmerDefinitif(string $id): void
    {
        $bien = $this->charger((int) $id, true);
        render('bien_confirmation', [
            'titre'  => 'Supprimer définitivement ce bien ?',
            'bien'   => $bien,
            'mode'   => 'definitif',
            'action' => '/biens/' . (int) $bien['id'] . '/supprimer-definitivement',
            'retour' => '/corbeille',
        ]);
    }

    public function supprimerDefinitif(string $id): void
    {
        $bien = $this->charger((int) $id, true);
        if ((new BienModel())->estCommande((int) $bien['id'])) {
            flash('erreur', 'Ce bien figure dans une commande : il reste dans la corbeille et ne peut pas être supprimé définitivement.');
            Flight::redirect('/corbeille');
            return;
        }
        $titre = (new BienModel())->supprimerDefinitivement((int) $id, $this->userId());
        if ($titre === null) {
            abort(404, '404', ['titre' => 'Page introuvable']);
        }
        flash('succes', 'Le bien « ' . $titre . ' » a été supprimé définitivement.');
        Flight::redirect('/corbeille');
    }
}
