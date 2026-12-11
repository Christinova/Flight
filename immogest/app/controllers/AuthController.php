<?php
class AuthController
{
    // ---------- Inscription ----------

    public function showRegister(): void
    {
        render('register', [
            'titre' => 'Créer un compte',
            'erreurs' => [],
            'anciens' => [],
        ]);
    }

    public function register(): void
    {
        $nom = $_POST['nom'] ?? null;
        $email = $_POST['email'] ?? null;
        $password = $_POST['mot_de_passe'] ?? null;
        $confirmation = $_POST['confirmation'] ?? null;

        if (
            !is_string($nom)
            || !is_string($email)
            || !is_string($password)
            || !is_string($confirmation)
        ) {
            setFlash('danger', 'Veuillez remplir correctement le formulaire.');
            Flight::redirect('/inscription', 303);
            return;
        }

        $nom = trim($nom);
        $email = strtolower(trim($email));

        if ($nom === '' || strlen($nom) > 100) {
            setFlash('danger', 'Le nom est obligatoire et ne doit pas dépasser 100 caractères.');
            Flight::redirect('/inscription', 303);
            return;
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            setFlash('danger', 'Veuillez saisir une adresse e-mail valide.');
            Flight::redirect('/inscription', 303);
            return;
        }

        if (strlen($password) < 8 || strlen($password) > 72) {
            setFlash('danger', 'Le mot de passe doit contenir entre 8 et 72 octets.');
            Flight::redirect('/inscription', 303);
            return;
        }

        if ($password !== $confirmation) {
            setFlash('danger', 'Les deux mots de passe ne correspondent pas.');
            Flight::redirect('/inscription', 303);
            return;
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        if ($passwordHash === false) {
            throw new RuntimeException('Impossible de hacher le mot de passe.');
        }

        if (!UserModel::create($nom, $email, $passwordHash)) {
            setFlash('danger', 'Un compte utilise déjà cette adresse e-mail.');
            Flight::redirect('/inscription', 303);
            return;
        }

        setFlash('success', 'Votre compte a été créé. Vous pouvez vous connecter.');
        Flight::redirect('/connexion', 303);
    }

    // ---------- Connexion ----------

    public function showLogin(): void
    {
        render('login', [
            'titre' => 'Connexion',
            'erreurs' => [],
            'anciens' => [],
        ]);
    }

    public function login(): void
    {
        $emailBrut = $_POST['email'] ?? '';
        $passwordBrut = $_POST['mot_de_passe'] ?? '';
        $email = is_string($emailBrut) ? strtolower(trim($emailBrut)) : '';
        $password = is_string($passwordBrut) ? $passwordBrut : '';
        $erreurs = [];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
            $erreurs['email'] = 'Saisissez une adresse e-mail valide.';
        }
        if ($password === '' || strlen($password) > 72) {
            $erreurs['mot_de_passe'] = 'Saisissez un mot de passe valide.';
        }
        if ($erreurs) {
            render('login', [
                'titre' => 'Connexion',
                'erreurs' => $erreurs,
                'anciens' => ['email' => $email],
            ], 422);
            return;
        }

        $ip = filter_var($_SERVER['REMOTE_ADDR'] ?? '', FILTER_VALIDATE_IP);
        if ($ip === false) {
            throw new RuntimeException('Adresse IP cliente indisponible.');
        }
        $tentatives = new TentativeModel();

        if ($tentatives->tropDEchecs($email, $ip)) {
            render('login', [
                'titre' => 'Connexion',
                'erreurs' => ['mot_de_passe' => 'Trop de tentatives échouées. Réessayez dans 15 minutes.'],
                'anciens' => ['email' => $email],
            ], 429);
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
        render('login', [
            'titre' => 'Connexion',
            'erreurs' => ['mot_de_passe' => 'Adresse e-mail ou mot de passe incorrect.'],
            'anciens' => ['email' => $email],
        ], 401);
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
        flash('succes', 'Vous avez été déconnecté.');
        Flight::redirect('/connexion');
    }
}
