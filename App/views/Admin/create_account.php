<h1>Créer un compte</h1>

<?php if (!empty($error)): ?>
    <p class="form-error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form class="form" method="post" action="?url=register">

    <label for="firstName">Prénom</label>
    <input type="text" id="firstName" name="firstName" maxlength="255"
        value="<?= htmlspecialchars($values['firstName'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required autofocus>

    <label for="lastName">Nom</label>
    <input type="text" id="lastName" name="lastName" maxlength="255"
        value="<?= htmlspecialchars($values['lastName'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>

    <label for="login">Identifiant</label>
    <input type="number" id="login" name="login" min="1" max="2147483647" step="1"
        value="<?= htmlspecialchars($values['login'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>

    <label for="password">Mot de passe</label>
    <input type="password" id="password" name="password" required>

    <button type="submit" class="button">Créer un compte</button>
</form>