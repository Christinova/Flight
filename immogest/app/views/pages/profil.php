<nav class="ariane" aria-label="Fil d'Ariane">
    <a href="/">Accueil</a> › Profil
</nav>

<h1>Profil et paramètres</h1>
<p>Modifiez vos coordonnées ou choisissez un nouveau mot de passe.</p>

<section class="fiche profil-section" aria-labelledby="titre-coordonnees">
    <h2 id="titre-coordonnees">Coordonnées</h2>
    <?php if (!empty($emailEnAttente)): ?>
        <p class="flash flash-succes" role="status">
            Vérifiez <?= e($emailEnAttente) ?> pour appliquer le changement d’adresse.
            <a href="/verification">Consulter ou renvoyer le lien</a>.
        </p>
    <?php endif; ?>
    <?php if ($erreursProfil): ?>
        <div class="flash flash-erreur" role="alert">Corrigez les erreurs indiquées dans ce formulaire.</div>
    <?php endif; ?>
    <form method="post" action="/profil" class="formulaire formulaire-profil" data-prevent-double-submit>
    <?= csrfField() ?>
        <div class="<?= isset($erreursProfil['nom']) ? 'champ champ-erreur' : 'champ' ?>">
            <label for="nom">Nom complet</label>
            <input type="text" id="nom" name="nom" minlength="2" maxlength="100" required autocomplete="name"
                   value="<?= e($valeursProfil['nom'] ?? $user['nom']) ?>"
                   aria-invalid="<?= isset($erreursProfil['nom']) ? 'true' : 'false' ?>">
            <?php if (isset($erreursProfil['nom'])): ?>
                <p class="erreur" role="alert"><?= e($erreursProfil['nom']) ?></p>
            <?php endif; ?>
        </div>
        <div class="<?= isset($erreursProfil['email']) ? 'champ champ-erreur' : 'champ' ?>">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" maxlength="150" required autocomplete="email"
                   value="<?= e($valeursProfil['email'] ?? $user['email']) ?>"
                   aria-invalid="<?= isset($erreursProfil['email']) ? 'true' : 'false' ?>">
            <?php if (isset($erreursProfil['email'])): ?>
                <p class="erreur" role="alert"><?= e($erreursProfil['email']) ?></p>
            <?php endif; ?>
        </div>
        <button type="submit" class="bouton">Enregistrer mes coordonnées</button>
    </form>
</section>

<section class="fiche profil-section" aria-labelledby="titre-mot-de-passe">
    <h2 id="titre-mot-de-passe">Changer le mot de passe</h2>
    <?php if ($erreursMotDePasse): ?>
        <div class="flash flash-erreur" role="alert">Corrigez les erreurs indiquées dans ce formulaire.</div>
    <?php endif; ?>
    <form method="post" action="/profil/mot-de-passe" class="formulaire formulaire-profil" data-prevent-double-submit>
    <?= csrfField() ?>
        <div class="<?= isset($erreursMotDePasse['ancien_mot_de_passe']) ? 'champ champ-erreur' : 'champ' ?>">
            <label for="ancien_mot_de_passe">Mot de passe actuel</label>
            <input type="password" id="ancien_mot_de_passe" name="ancien_mot_de_passe" maxlength="72" required
                   autocomplete="current-password"
                   aria-invalid="<?= isset($erreursMotDePasse['ancien_mot_de_passe']) ? 'true' : 'false' ?>">
            <?php if (isset($erreursMotDePasse['ancien_mot_de_passe'])): ?>
                <p class="erreur" role="alert"><?= e($erreursMotDePasse['ancien_mot_de_passe']) ?></p>
            <?php endif; ?>
        </div>
        <div class="<?= isset($erreursMotDePasse['nouveau_mot_de_passe']) ? 'champ champ-erreur' : 'champ' ?>">
            <label for="nouveau_mot_de_passe">Nouveau mot de passe (8 caractères minimum)</label>
            <input type="password" id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" minlength="8" maxlength="72" required
                   autocomplete="new-password"
                   aria-invalid="<?= isset($erreursMotDePasse['nouveau_mot_de_passe']) ? 'true' : 'false' ?>">
            <?php if (isset($erreursMotDePasse['nouveau_mot_de_passe'])): ?>
                <p class="erreur" role="alert"><?= e($erreursMotDePasse['nouveau_mot_de_passe']) ?></p>
            <?php endif; ?>
        </div>
        <div class="<?= isset($erreursMotDePasse['confirmation']) ? 'champ champ-erreur' : 'champ' ?>">
            <label for="confirmation">Confirmer le nouveau mot de passe</label>
            <input type="password" id="confirmation" name="confirmation" minlength="8" maxlength="72" required
                   autocomplete="new-password"
                   aria-invalid="<?= isset($erreursMotDePasse['confirmation']) ? 'true' : 'false' ?>">
            <?php if (isset($erreursMotDePasse['confirmation'])): ?>
                <p class="erreur" role="alert"><?= e($erreursMotDePasse['confirmation']) ?></p>
            <?php endif; ?>
        </div>
        <button type="submit" class="bouton">Changer le mot de passe</button>
    </form>
</section>
