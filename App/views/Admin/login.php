<h1>Connexion</h1>

<?php if (!empty($success)): ?>
    <p><?= htmlspecialchars($success) ?></p>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <p class="form-error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form class="form" method="post" action="?url=login">
    <label for="login">Identifiant</label>
    <input type="text" id="login" name="login" required autofocus>

    <label for="password">Mot de passe</label>
    <input type="password" id="password" name="password" required>

    <button type="submit" class="button">Se connecter</button>
</form>