<?php
class AuthController
{
    // ---------- Inscription ----------

    public function showRegister(): void
    {
        if (currentRole() !== null) {
            Flight::redirect(empty($_SESSION['user']['email_verified_at']) ? '/verification' : '/');
            return;
        }
        render('register', ['titre' => 'Inscription', 'erreurs' => [], 'anciens' => []]);
    }

    public function register(): void
    {
        $data = Flight::request()->data;
        $nomBrut = $data->nom ?? '';
        $emailBrut = $data->email ?? '';
        $motDePasse = $data->mot_de_passe ?? '';
        $confirmation = $data->confirmation ?? '';
        $nom = is_string($nomBrut) ? trim($nomBrut) : '';
        $email = is_string($emailBrut) ? strtolower(trim($emailBrut)) : '';
        $motDePasse = is_string($motDePasse) ? $motDePasse : '';
        $confirmation = is_string($confirmation) ? $confirmation : '';

        $erreurs = [];

        if (mb_strlen($nom) < 2 || mb_strlen($nom) > 100) {
            $erreurs['nom'] = 'Le nom doit contenir entre 2 et 100 caractères.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
            $erreurs['email'] = 'Saisissez une adresse e-mail valide, par exemple nom@exemple.com.';
        }
        if (mb_strlen($motDePasse) < 8 || strlen($motDePasse) > 72) {
            $erreurs['mot_de_passe'] = 'Le mot de passe doit contenir au moins 8 caractères et au maximum 72 octets.';
        } elseif ($motDePasse !== $confirmation) {
            $erreurs['confirmation'] = 'La confirmation ne correspond pas au mot de passe.';
        }

        $users = new UserModel();
        if (!isset($erreurs['email']) && $users->findByEmail($email) !== null) {
            $erreurs['email'] = 'Cette adresse e-mail est déjà utilisée.';
        }

        if ($erreurs) {
            render('register', [
                'titre'   => 'Inscription',
                'erreurs' => $erreurs,
                'anciens' => ['nom' => $nom, 'email' => $email],
            ], 422);
            return;
        }

        try {
            $userId = $users->create($nom, $email, password_hash($motDePasse, PASSWORD_DEFAULT));
        } catch (PDOException $ex) {
            render('register', [
                'titre'   => 'Inscription',
                'erreurs' => ['email' => 'Cette adresse e-mail est déjà utilisée.'],
                'anciens' => ['nom' => $nom, 'email' => $email],
            ], 422);
            return;
        }

        $jeton = (new EmailVerificationModel())->creerJeton($userId, $email);
        try {
            EmailOutbox::envoyerLienVerification($email, $jeton);
        } catch (Throwable $e) {
            error_log('Échec de création du message de vérification.');
            flash('erreur', 'Le lien de vérification n’a pas pu être préparé. Réessayez avec le bouton de renvoi.');
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $userId,
            'nom' => $nom,
            'email' => $email,
            'role' => 'agent',
            'email_verified_at' => null,
        ];
        $_SESSION['derniere_activite'] = time();
        flash('succes', 'Votre compte est créé. Confirmez votre adresse e-mail pour accéder aux annonces et aux autres fonctions.');
        Flight::redirect('/verification');
    }

    // ---------- Mot de passe oublié ----------

    public function showForgotPassword(): void
    {
        render('password_forgot', [
            'titre' => 'Mot de passe oublié',
            'erreurs' => [],
            'anciens' => [],
            'message' => null,
        ]);
    }

    public function requestPasswordReset(): void
    {
        $data = Flight::request()->data;
        $emailBrut = $data->email ?? '';
        $email = is_string($emailBrut) ? strtolower(trim($emailBrut)) : '';
        $erreurs = [];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
            $erreurs['email'] = 'Saisissez une adresse e-mail valide (150 caractères maximum).';
        }

        if ($erreurs) {
            render('password_forgot', [
                'titre' => 'Mot de passe oublié',
                'erreurs' => $erreurs,
                'anciens' => ['email' => $email],
                'message' => null,
            ], 422);
            return;
        }

        $message = 'Si un compte actif correspond à cette adresse, un lien de réinitialisation vient d’être préparé. L’envoi de test est simulé dans le projet.';
        $limiteur = new PasswordResetModel();
        $ip = (string) Flight::request()->ip;

        if ($limiteur->autoriserDemande($ip)) {
            $jeton = $limiteur->creerJeton($email);
            if ($jeton !== null) {
                try {
                    EmailOutbox::envoyerLienReinitialisation($email, $jeton);
                } catch (Throwable $e) {
                    // Ne révèle pas si le compte existe ni la raison de l'échec à l'écran.
                    error_log('Échec de la boîte de courriel simulée pour une réinitialisation.');
                }
            }
        }

        render('password_forgot', [
            'titre' => 'Mot de passe oublié',
            'erreurs' => [],
            'anciens' => ['email' => $email],
            'message' => $message,
        ]);
    }

    public function showResetPassword(): void
    {
        $jetonBrut = $_GET['token'] ?? '';
        $jeton = is_string($jetonBrut) ? $jetonBrut : '';
        $valide = (new PasswordResetModel())->jetonValide($jeton);

        render('password_reset', [
            'titre' => 'Choisir un nouveau mot de passe',
            'jeton' => $valide ? $jeton : '',
            'erreurs' => $valide ? [] : ['jeton' => 'Ce lien est invalide, expiré ou a déjà été utilisé. Demandez un nouveau lien.'],
        ], $valide ? 200 : 400);
    }

    public function resetPassword(): void
    {
        $data = Flight::request()->data;
        $jetonBrut = $data->token ?? '';
        $motDePasseBrut = $data->mot_de_passe ?? '';
        $confirmationBrute = $data->confirmation ?? '';
        $jeton = is_string($jetonBrut) ? $jetonBrut : '';
        $motDePasse = is_string($motDePasseBrut) ? $motDePasseBrut : '';
        $confirmation = is_string($confirmationBrute) ? $confirmationBrute : '';
        $erreurs = [];

        $reset = new PasswordResetModel();
        if (!$reset->jetonValide($jeton)) {
            $erreurs['jeton'] = 'Ce lien est invalide, expiré ou a déjà été utilisé. Demandez un nouveau lien.';
        }
        if (mb_strlen($motDePasse) < 8 || strlen($motDePasse) > 72) {
            $erreurs['mot_de_passe'] = 'Le mot de passe doit contenir au moins 8 caractères et au maximum 72 octets.';
        } elseif ($motDePasse !== $confirmation) {
            $erreurs['confirmation'] = 'La confirmation ne correspond pas au mot de passe.';
        }

        if ($erreurs) {
            render('password_reset', [
                'titre' => 'Choisir un nouveau mot de passe',
                'jeton' => $jeton,
                'erreurs' => $erreurs,
            ], 422);
            return;
        }

        $ok = $reset->reinitialiser($jeton, password_hash($motDePasse, PASSWORD_DEFAULT));
        if (!$ok) {
            render('password_reset', [
                'titre' => 'Choisir un nouveau mot de passe',
                'jeton' => '',
                'erreurs' => ['jeton' => 'Ce lien est invalide, expiré ou a déjà été utilisé. Demandez un nouveau lien.'],
            ], 400);
            return;
        }

        flash('succes', 'Votre mot de passe a été modifié. Vous pouvez vous connecter.');
        Flight::redirect('/connexion');
    }

    // ---------- Connexion ----------

    public function showLogin(): void
    {
        if (currentRole() !== null) {
            Flight::redirect(empty($_SESSION['user']['email_verified_at']) ? '/verification' : '/');
            return;
        }
        render('login', ['titre' => 'Connexion', 'erreur' => null, 'anciens' => []]);
    }

    public function login(): void
    {
        $data       = Flight::request()->data;
        $emailBrut  = $data->email ?? '';
        $motDePasse = $data->mot_de_passe ?? '';
        $email      = is_string($emailBrut) ? strtolower(trim($emailBrut)) : '';
        $motDePasse = is_string($motDePasse) ? $motDePasse : '';
        $ip         = (string) Flight::request()->ip;

        $erreurs = [];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
            $erreurs['email'] = 'Saisissez une adresse e-mail valide (150 caractères maximum).';
        }
        if ($motDePasse === '' || strlen($motDePasse) > 72) {
            $erreurs['mot_de_passe'] = 'Saisissez un mot de passe (72 octets maximum).';
        }
        if ($erreurs) {
            render('login', [
                'titre' => 'Connexion',
                'erreur' => null,
                'erreurs' => $erreurs,
                'anciens' => ['email' => $email],
            ], 422);
            return;
        }

        $tentatives = new TentativeModel();

        // 1. Trop d'échecs récents : on bloque avant tout calcul
        if ($tentatives->tropDEchecs($email, $ip)) {
            render('login', [
                'titre'   => 'Connexion',
                'erreur'  => 'Trop de tentatives échouées. Réessayez dans 15 minutes.',
                'erreurs' => ['mot_de_passe' => 'Trop de tentatives échouées. Réessayez dans 15 minutes.'],
                'anciens' => ['email' => $email],
            ], 429);
            return;
        }

        // 2. Vérification. Même si l'e-mail n'existe pas, on exécute
        //    password_verify pour que le temps de réponse soit comparable.
        $user = (new UserModel())->findByEmail($email);
        $hash = $user['mot_de_passe'] ?? password_hash(bin2hex(random_bytes(8)), PASSWORD_DEFAULT);
        $ok   = password_verify($motDePasse, $hash) && $user !== null && (int) $user['actif'] === 1;

        if (!$ok) {
            $tentatives->enregistrerEchec($email, $ip);
            AuditLogModel::enregistrer(
                $user !== null ? (int) $user['id'] : null,
                'connexion_echouee',
                'authentification'
            );
            // Message volontairement identique pour : e-mail inconnu,
            // mauvais mot de passe, compte désactivé.
            render('login', [
                'titre'   => 'Connexion',
                'erreur'  => 'E-mail ou mot de passe incorrect.',
                'erreurs' => ['mot_de_passe' => 'E-mail ou mot de passe incorrect.'],
                'anciens' => ['email' => $email],
            ], 401);
            return;
        }

        // 3. Succès
        $tentatives->effacer($email, $ip);
        session_regenerate_id(true);   // nouvel identifiant de session (anti fixation)
        $_SESSION['user'] = [
            'id'    => (int) $user['id'],
            'nom'   => $user['nom'],
            'email' => $user['email'],
            'role'  => $user['role'],
            'email_verified_at' => $user['email_verified_at'] ?? null,
        ];
        $_SESSION['derniere_activite'] = time();

        if (empty($user['email_verified_at'])) {
            flash('succes', 'Connexion réussie. Confirmez votre adresse e-mail pour accéder aux fonctions du compte.');
            Flight::redirect('/verification');
            return;
        }
        flash('succes', 'Bienvenue ' . $user['nom'] . ', vous êtes connecté.');
        Flight::redirect('/');
    }

    // ---------- Déconnexion ----------

    public function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
        flash('succes', 'Vous avez été déconnecté.');
        Flight::redirect('/connexion');
    }
}
