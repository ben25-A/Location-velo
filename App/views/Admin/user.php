<h1>Comptes utilisateurs</h1>

<p><a href="?url=dashboard">← Retour au tableau de bord</a></p>

<?php if (!empty($flash)): ?>
    <p class="form-success"><?= htmlspecialchars($flash) ?></p>
<?php endif; ?>

<?php if (!empty($flashError)): ?>
    <p class="form-error"><?= htmlspecialchars($flashError) ?></p>
<?php endif; ?>

<h2>Créer un compte</h2>

<?php if (!empty($error)): ?>
    <p class="form-error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form class="form" method="post" action="?url=user-store">
    <label for="firstname">Prénom</label>
    <input type="text" id="firstname" name="firstname" maxlength="255"
        value="<?= htmlspecialchars($values['firstname']) ?>" required>

    <label for="lastname">Nom</label>
    <input type="text" id="lastname" name="lastname" maxlength="255"
        value="<?= htmlspecialchars($values['lastname']) ?>" required>

    <label for="login">Identifiant (nombre)</label>
    <input type="number" id="login" name="login" min="1" max="2147483647"
        value="<?= htmlspecialchars($values['login']) ?>" required>

    <label for="password">Mot de passe</label>
    <input type="password" id="password" name="password" required>

    <label for="role">Rôle</label>
    <select id="role" name="role">
        <?php foreach ($roles as $role): ?>
            <option value="<?= $role ?>" <?= $values['role'] === $role ? 'selected' : '' ?>><?= $role ?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit" class="button">Créer le compte</button>
</form>

<h2>Comptes existants (<?= count($users) ?>)</h2>

<div class="table-wrapper">
    <table class="table">
        <thead>
            <tr>
                <th>Identifiant</th>
                <th>Nom</th>
                <th>Rôle</th>
                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <th>Action</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= (int) $u['login'] ?></td>
                    <td><?= htmlspecialchars($u['firstname'] . ' ' . $u['lastname']) ?></td>
                    <td><?= htmlspecialchars($u['role']) ?></td>

                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                        <td>
                            <?php if ((int) $u['user_id'] !== (int) $_SESSION['user']['id']): ?>
                                <form method="post" action="?url=user-delete"
                                    onsubmit="return confirm('Supprimer ce compte et toutes ses réservations ?')">
                                    <input type="hidden" name="user_id" value="<?= (int) $u['user_id'] ?>">
                                    <button type="submit" class="button button-danger">Supprimer</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>