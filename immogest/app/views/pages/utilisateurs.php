<h1>Utilisateurs</h1>

<?php if (!$users): ?>
    <p>Aucun utilisateur pour le moment. Les comptes apparaîtront ici après leur inscription.</p>
<?php else: ?>
    <table class="tableau">
        <thead>
            <tr><th>Nom</th><th>E-mail</th><th>Rôle</th><th>État</th><th>Inscrit le</th></tr>
        </thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= e($u['nom']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><?= e($u['role']) ?></td>
                <td><?= $u['actif'] ? 'Actif' : 'Désactivé' ?></td>
                <td><?= e($u['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
