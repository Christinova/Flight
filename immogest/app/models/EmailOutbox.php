<?php

class EmailOutbox
{
    public static function envoyerLienReinitialisation(string $email, string $jeton): void
    {
        self::enregistrerLien(
            $email,
            'Réinitialisation du mot de passe',
            '/mot-de-passe/reinitialiser?token=' . rawurlencode($jeton)
        );
    }

    public static function envoyerLienVerification(string $email, string $jeton): void
    {
        self::enregistrerLien(
            $email,
            'Vérification de l’adresse e-mail',
            '/email/verifier?token=' . rawurlencode($jeton)
        );
    }

    private static function enregistrerLien(string $email, string $objet, string $chemin): void
    {
        $base = getenv('APP_BASE_URL') ?: 'http://127.0.0.1:8000';
        $url = rtrim($base, '/') . $chemin;
        $message = json_encode([
            'date_utc' => gmdate('Y-m-d H:i:s'),
            'destinataire' => $email,
            'objet' => $objet,
            'lien' => $url,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

        $fichier = __DIR__ . '/../../storage/mail-outbox.log';
        $ecrit = file_put_contents($fichier, $message . PHP_EOL, FILE_APPEND | LOCK_EX);
        if ($ecrit === false) {
            throw new RuntimeException('Impossible d’écrire dans la boîte de courriel simulée.');
        }

        @chmod($fichier, 0600);
    }
}
