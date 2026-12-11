<?php

class ProfileController
{
    public function show(): void
    {
        $this->afficher([], []);
    }

    public function updateDetails(): void
    {
        $data = Flight::request()->data;
        $nomBrut = $data->nom ?? '';
        $emailBrut = $data->email ?? '';
        $nom = is_string($nomBrut) ? trim($nomBrut) : '';
        $email = is_string($emailBrut) ? strtolower(trim($emailBrut)) : '';
        $erreursProfil = [];

        if (mb_strlen($nom) < 2 || mb_strlen($nom) > 100) {
            $erreursProfil['nom'] = 'Le nom doit contenir entre 2 et 100 caractères.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
            $erreursProfil['email'] = 'Saisissez une adresse e-mail valide (150 caractères maximum).';
        }

        $userId = (int) $_SESSION['user']['id'];
        $modele = new UserModel();
        if (!isset($erreursProfil['email'])) {
            if (!(new EmailVerificationModel())->emailDisponible($email, $userId)) {
                $erreursProfil['email'] = 'Cette adresse e-mail est déjà utilisée.';
            }
        }

        if ($erreursProfil) {
            $this->afficher($erreursProfil, [], ['nom' => $nom, 'email' => $email], 422);
            return;
        }

        try {
            if (!$modele->updateName($userId, $nom)) {
                abort(404, '404', ['titre' => 'Compte introuvable']);
            }
        } catch (PDOException $e) {
            $this->afficher(
                ['email' => 'Cette adresse e-mail ne peut pas être utilisée.'],
                [],
                ['nom' => $nom, 'email' => $email],
                422
            );
            return;
        }

        $_SESSION['user']['nom'] = $nom;
        $emailActuel = (string) ($_SESSION['user']['email'] ?? '');
        if ($email !== $emailActuel) {
            $jeton = (new EmailVerificationModel())->creerJeton($userId, $email);
            $lienEnvoye = false;
            try {
                EmailOutbox::envoyerLienVerification($email, $jeton);
                $lienEnvoye = true;
            } catch (Throwable $e) {
                error_log('Échec de création du message de vérification.');
            }
            flash($lienEnvoye ? 'succes' : 'erreur', $lienEnvoye
                ? 'Un lien de confirmation a été préparé pour la nouvelle adresse. Votre adresse actuelle reste utilisée jusque-là.'
                : 'Le lien de confirmation n’a pas pu être préparé. Votre adresse actuelle reste utilisée; réessayez depuis la page de vérification.');
            Flight::redirect('/verification');
            return;
        }

        (new EmailVerificationModel())->annulerDemande($userId);
        flash('succes', 'Votre nom a été mis à jour.');
        Flight::redirect('/profil');
    }

    public function changePassword(): void
    {
        $data = Flight::request()->data;
        $ancienBrut = $data->ancien_mot_de_passe ?? '';
        $nouveauBrut = $data->nouveau_mot_de_passe ?? '';
        $confirmationBrute = $data->confirmation ?? '';
        $ancien = is_string($ancienBrut) ? $ancienBrut : '';
        $nouveau = is_string($nouveauBrut) ? $nouveauBrut : '';
        $confirmation = is_string($confirmationBrute) ? $confirmationBrute : '';
        $erreursMotDePasse = [];

        if ($ancien === '' || strlen($ancien) > 72) {
            $erreursMotDePasse['ancien_mot_de_passe'] = 'Saisissez votre mot de passe actuel.';
        }
        if (mb_strlen($nouveau) < 8 || strlen($nouveau) > 72) {
            $erreursMotDePasse['nouveau_mot_de_passe'] = 'Le nouveau mot de passe doit contenir au moins 8 caractères et au maximum 72 octets.';
        } elseif ($nouveau !== $confirmation) {
            $erreursMotDePasse['confirmation'] = 'La confirmation ne correspond pas au nouveau mot de passe.';
        }

        $userId = (int) $_SESSION['user']['id'];
        $modele = new UserModel();
        $user = $modele->findById($userId);
        if ($user === null || (int) $user['actif'] !== 1) {
            abort(404, '404', ['titre' => 'Compte introuvable']);
        }
        if (!$erreursMotDePasse && password_verify($nouveau, $user['mot_de_passe'])) {
            $erreursMotDePasse['nouveau_mot_de_passe'] = 'Choisissez un mot de passe différent de l’actuel.';
        }

        if (!$erreursMotDePasse && !$modele->changePassword($userId, $ancien, password_hash($nouveau, PASSWORD_DEFAULT))) {
            $erreursMotDePasse['ancien_mot_de_passe'] = 'Le mot de passe actuel est incorrect.';
        }

        if ($erreursMotDePasse) {
            $this->afficher([], $erreursMotDePasse, [], 422);
            return;
        }

        flash('succes', 'Votre mot de passe a été modifié.');
        Flight::redirect('/profil');
    }

    private function afficher(
        array $erreursProfil,
        array $erreursMotDePasse,
        array $valeursProfil = [],
        int $status = 200
    ): void {
        $user = (new UserModel())->findById((int) $_SESSION['user']['id']);
        if ($user === null) {
            abort(404, '404', ['titre' => 'Compte introuvable']);
        }

        render('profil', [
            'titre' => 'Profil et paramètres',
            'user' => $user,
            'erreursProfil' => $erreursProfil,
            'erreursMotDePasse' => $erreursMotDePasse,
            'valeursProfil' => $valeursProfil,
            'emailEnAttente' => (new EmailVerificationModel())->emailEnAttente((int) $_SESSION['user']['id']),
        ], $status);
    }
}
