<?php require __DIR__ . '/../include/header.php'; ?>

<h1>Utilisateurs</h1>
<div class="table-defilante">
    <table class="tableau">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Adresse e-mail</th>
                <th>Rôle</th>
                <th>État</th>
                <th>Créé le</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= e($user['nom']) ?></td>
                    <td><?= e($user['email']) ?></td>
                    <td><?= e($user['role']) ?></td>
                    <td><?= (int) $user['actif'] === 1 ? 'Actif' : 'Désactivé' ?></td>
                    <td><?= e($user['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../include/footer.php'; ?>
