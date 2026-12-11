<?php

class EmailVerificationController
{
    public function show(): void
    {
        $user = (new UserModel())->findById((int) ($_SESSION['user']['id'] ?? 0));
        if ($user === null || (int) $user['actif'] !== 1) {
            Flight::redirect('/connexion');
            return;
        }

        render('email_verification', [
            'titre' => 'Vérification de l’adresse e-mail',
            'user' => $user,
            'emailEnAttente' => (new EmailVerificationModel())->emailEnAttente((int) $user['id']),
        ]);
    }

    public function resend(): void
    {
        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        $modele = new EmailVerificationModel();
        $email = $modele->emailEnAttente($userId);

        if ($email === null) {
            flash('succes', 'Aucune vérification n’est en attente pour ce compte.');
            Flight::redirect('/verification');
            return;
        }

        if (!$modele->autoriserRenvoi($userId)) {
            flash('erreur', 'Trop de demandes. Réessayez dans 15 minutes.');
            Flight::redirect('/verification');
            return;
        }

        try {
            $jeton = $modele->creerJeton($userId, $email);
            EmailOutbox::envoyerLienVerification($email, $jeton);
            flash('succes', 'Un nouveau lien de vérification a été envoyé. Il expire après 24 heures.');
        } catch (Throwable $e) {
            error_log('Échec du renvoi du message de vérification.');
            flash('erreur', 'Le lien n’a pas pu être préparé. Réessayez plus tard.');
        }

        Flight::redirect('/verification');
    }

    public function verify(): void
    {
        $token = $_GET['token'] ?? '';
        $resultat = is_string($token) ? (new EmailVerificationModel())->verifier($token) : null;

        if ($resultat === null) {
            flash('erreur', 'Ce lien est invalide, expiré ou déjà utilisé. Demandez un nouveau lien depuis la page de vérification.');
            Flight::redirect(currentRole() === null ? '/connexion' : '/verification');
            return;
        }

        if ((int) ($_SESSION['user']['id'] ?? 0) === $resultat['id']) {
            $_SESSION['user']['email'] = $resultat['email'];
            $_SESSION['user']['email_verified_at'] = gmdate('Y-m-d H:i:s');
        }
        flash('succes', 'Votre adresse e-mail est vérifiée. Vous pouvez maintenant utiliser votre compte.');
        Flight::redirect(currentRole() === null ? '/connexion' : '/');
    }
}
