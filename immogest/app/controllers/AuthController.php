<?php
class AuthController
{
    // ---------- Inscription ----------

    public function showRegister(): void
    {
        render('register', ['titre' => 'Créer un compte', 'erreurs' => [], 'anciens' => []]);
    }

    public function register(): void
    {
        $nomBrut = $_POST['nom'] ?? '';
        $emailBrut = $_POST['email'] ?? '';
        $passwordBrut = $_POST['mot_de_passe'] ?? '';
        $confirmationBrute = $_POST['confirmation'] ?? '';
        $nom = is_string($nomBrut) ? trim($nomBrut) : '';
        $email = is_string($emailBrut) ? strtolower(trim($emailBrut)) : '';
        $password = is_string($passwordBrut) ? $passwordBrut : '';
        $confirmation = is_string($confirmationBrute) ? $confirmationBrute : '';
        $erreurs = [];

        if (mb_strlen($nom) < 2 || mb_strlen($nom) > 100) {
            $erreurs['nom'] = 'Le nom doit contenir entre 2 et 100 caractères.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
            $erreurs['email'] = 'Saisissez une adresse e-mail valide.';
        }
        if (mb_strlen($password) < 8 || strlen($password) > 72) {
            $erreurs['mot_de_passe'] = 'Le mot de passe doit contenir au moins 8 caractères et au maximum 72 octets.';
        } elseif ($password !== $confirmation) {
            $erreurs['confirmation'] = 'La confirmation ne correspond pas au mot de passe.';
        }

        $users = new UserModel();
        if (!isset($erreurs['email']) && $users->findByEmail($email) !== null) {
            $erreurs['email'] = 'Cette adresse e-mail est déjà utilisée.';
        }

        if ($erreurs !== []) {
            render('register', [
                'titre' => 'Créer un compte',
                'erreurs' => $erreurs,
                'anciens' => ['nom' => $nom, 'email' => $email],
            ], 422);
            return;
        }

        try {
            $userId = $users->create($nom, $email, password_hash($password, PASSWORD_DEFAULT));
        } catch (PDOException $e) {
            render('register', [
                'titre' => 'Créer un compte',
                'erreurs' => ['email' => 'Cette adresse e-mail est déjà utilisée.'],
                'anciens' => ['nom' => $nom, 'email' => $email],
            ], 422);
            return;
        }

        try {
            $token = (new EmailVerificationModel())->creerJeton($userId, $email);
            EmailOutbox::envoyerLienVerification($email, $token);
        } catch (Throwable $e) {
            error_log('Échec de préparation du message de vérification.');
            flash('erreur', 'Le compte est créé, mais le lien de vérification n’a pas pu être préparé. Vous pourrez le renvoyer depuis cette page.');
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
        Flight::redirect('/verification', 303);
    }

    // ---------- Connexion ----------

    public function showLogin(): void
    {
        render('login', ['titre' => 'Connexion', 'erreurs' => [], 'anciens' => []]);
    }

    public function showForgotPassword(): void
    {
        render('password_forgot', [
            'titre' => 'Mot de passe oublié',
            'message' => null,
            'erreurs' => [],
            'anciens' => [],
        ]);
    }

    public function requestPasswordReset(): void
    {
        $email = $_POST['email'] ?? null;
        $email = is_string($email) ? strtolower(trim($email)) : '';
        $erreurs = [];
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || strlen($email) > 150) {
            $erreurs['email'] = 'Saisissez une adresse e-mail valide.';
        }
        if ($erreurs !== []) {
            render('password_forgot', [
                'titre' => 'Mot de passe oublié',
                'message' => null,
                'erreurs' => $erreurs,
                'anciens' => ['email' => $email],
            ], 422);
            return;
        }

        $ip = filter_var($_SERVER['REMOTE_ADDR'] ?? null, FILTER_VALIDATE_IP);
        if ($ip === false) {
            throw new RuntimeException('Adresse IP cliente indisponible.');
        }
        $modele = new PasswordResetModel();
        if (!$modele->autoriserDemande($ip)) {
            flash('erreur', 'Trop de demandes. Réessayez dans 15 minutes.');
            Flight::redirect('/mot-de-passe-oublie', 303);
            return;
        }

        // Réponse et redirection identiques, que le compte existe ou non.
        $jeton = $modele->creerJeton($email);
        if ($jeton !== null) {
            EmailOutbox::envoyerLienReinitialisation($email, $jeton);
        }
        render('password_forgot', [
            'titre' => 'Mot de passe oublié',
            'message' => 'Si un compte correspond à cette adresse, un lien de réinitialisation a été préparé.',
            'erreurs' => [],
            'anciens' => [],
        ]);
    }

    public function showResetPassword(): void
    {
        $jeton = $_GET['token'] ?? '';
        $jeton = is_string($jeton) ? $jeton : '';
        $valide = (new PasswordResetModel())->jetonValide($jeton);
        render('password_reset', [
            'titre' => 'Choisir un nouveau mot de passe',
            'jeton' => $valide ? $jeton : '',
            'erreurs' => $valide ? [] : ['jeton' => 'Ce lien est invalide, expiré ou déjà utilisé. Demandez un nouveau lien.'],
        ], $valide ? 200 : 400);
    }

    public function resetPassword(): void
    {
        $jeton = $_POST['token'] ?? '';
        $motDePasse = $_POST['mot_de_passe'] ?? '';
        $confirmation = $_POST['confirmation'] ?? '';
        $erreurs = [];
        if (!is_string($jeton) || !(new PasswordResetModel())->jetonValide($jeton)) {
            $erreurs['jeton'] = 'Ce lien est invalide, expiré ou déjà utilisé. Demandez un nouveau lien.';
        } elseif (!is_string($motDePasse) || strlen($motDePasse) < 8 || strlen($motDePasse) > 72) {
            $erreurs['mot_de_passe'] = 'Le mot de passe doit contenir entre 8 et 72 octets.';
        } elseif (!is_string($confirmation) || $motDePasse !== $confirmation) {
            $erreurs['confirmation'] = 'Les deux mots de passe ne correspondent pas.';
        }

        if ($erreurs !== []) {
            render('password_reset', [
                'titre' => 'Choisir un nouveau mot de passe',
                'jeton' => $jeton,
                'erreurs' => $erreurs,
            ], 422);
            return;
        }

        $hachage = password_hash($motDePasse, PASSWORD_DEFAULT);
        if ($hachage === false || !(new PasswordResetModel())->reinitialiser($jeton, $hachage)) {
            render('password_reset', [
                'titre' => 'Choisir un nouveau mot de passe',
                'jeton' => '',
                'erreurs' => ['jeton' => 'Ce lien est invalide, expiré ou déjà utilisé. Demandez un nouveau lien.'],
            ], 400);
            return;
        }
        flash('succes', 'Votre mot de passe a été modifié. Vous pouvez vous connecter.');
        Flight::redirect('/connexion', 303);
    }

    public function login(): void
    {
        $email = $_POST['email'] ?? null;
        $password = $_POST['mot_de_passe'] ?? null;

        if (!is_string($email) || !is_string($password)) {
            flash('erreur', 'Adresse e-mail ou mot de passe incorrect.');
            Flight::redirect('/connexion', 303);
            return;
        }

        $email = strtolower(trim($email));
        $ip = filter_var($_SERVER['REMOTE_ADDR'] ?? null, FILTER_VALIDATE_IP);
        if ($ip === false) {
            throw new RuntimeException('Adresse IP cliente indisponible.');
        }

        $tentatives = new TentativeModel();
        if ($tentatives->tropDEchecs($email, $ip)) {
            flash('erreur', 'Trop de tentatives. Réessayez dans 15 minutes.');
            Flight::redirect('/connexion', 303);
            return;
        }

        $user = (new UserModel())->findByEmail($email);
        if (
            $user !== null
            && (int) $user['actif'] === 1
            && password_verify($password, $user['mot_de_passe'])
        ) {
            $tentatives->effacer($email, $ip);

            if (!session_regenerate_id(true)) {
                throw new RuntimeException('Impossible de renouveler la session.');
            }

            unset($user['mot_de_passe']);
            $_SESSION['user'] = $user;
            $_SESSION['derniere_activite'] = time();
            if (empty($user['email_verified_at'])) {
                flash('erreur', 'Vérifiez votre adresse e-mail pour accéder aux fonctions du compte.');
                Flight::redirect('/verification', 303);
                return;
            }
            flash('succes', 'Connexion réussie.');
            Flight::redirect('/', 303);
            return;
        }

        $tentatives->enregistrerEchec($email, $ip);
        AuditLogModel::enregistrer(
            $user !== null ? (int) $user['id'] : null,
            'connexion_echouee',
            'authentification'
        );
        flash('erreur', 'Adresse e-mail ou mot de passe incorrect.');
        Flight::redirect('/connexion', 303);
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
        flash('succes', 'Vous avez été déconnecté.');
        Flight::redirect('/connexion');
    }
}
