<section class="fiche verification-email">
    <p class="produits-surtitre">SÉCURITÉ DU COMPTE</p>
    <h1>Vérifiez votre adresse e-mail</h1>

    <?php if (empty($user['email_verified_at'])): ?>
        <p>L’adresse à confirmer est <strong><?= e($emailEnAttente ?? $user['email']) ?></strong>.</p>
        <p>Ouvrez le lien reçu pour confirmer l’adresse. Il est valable 24 heures. Tant que l’adresse n’est pas vérifiée, l’accès aux annonces et aux fonctions du compte reste limité.</p>
    <?php elseif ($emailEnAttente !== null): ?>
        <p>Votre adresse actuelle <strong><?= e($user['email']) ?></strong> reste active.</p>
        <p>Confirmez <strong><?= e($emailEnAttente) ?></strong> avec le lien envoyé. Le changement ne sera appliqué qu’après confirmation.</p>
    <?php else: ?>
        <p>Votre adresse <strong><?= e($user['email']) ?></strong> est vérifiée.</p>
        <a class="bouton" href="/">Continuer</a>
    <?php endif; ?>

    <?php if ($emailEnAttente !== null): ?>
        <p>Envoi simulé : le lien est ajouté à <code>immogest/storage/mail-outbox.log</code>.</p>
        <form method="post" action="/verification/renvoyer" data-prevent-double-submit>
            <button type="submit" class="bouton secondaire">Renvoyer le lien</button>
        </form>
    <?php endif; ?>
    <p><a href="/deconnexion">Se déconnecter</a></p>
</section>
