<h1>Enregistrer un vélo</h1>

<?php if (!empty($error)): ?>
    <p class="form-error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form class="form" method="post" action="?url=bike-store" enctype="multipart/form-data">
    <label for="registration_number">Numéro d'immatriculation</label>
    <input type="text" id="registration_number" name="registration_number" maxlength="50"
        value="<?= htmlspecialchars($values['registration_number'] ?? '') ?>" required autofocus>

    <label for="photo">Photo (JPG, PNG ou WebP, 2 Mo max)</label>
    <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">

    <label>
        <input type="checkbox" name="availability" <?= !empty($values['availability']) ? 'checked' : '' ?>>
        Vélo disponible
    </label>

    <button type="submit" class="button">Enregistrer</button>
</form>