<h1>Réserver le vélo n° <?= htmlspecialchars($bike->getRegistrationNumber()) ?></h1>

<?php if (!empty($error)): ?>
    <p class="form-error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form class="form" method="post" action="<?= $action ?>">
    <input type="hidden" name="bike_id" value="<?= $bike->getBikeId() ?>">

    <label for="start_date">Début</label>
    <input type="datetime-local" id="start_date" name="start_date"
    value="<?= htmlspecialchars($_POST['start_date'] ?? '') ?>" required>

    <label for="end_date">Fin</label>
    <input type="datetime-local" id="end_date" name="end_date"
    value="<?= htmlspecialchars($_POST['end_date'] ?? '') ?>" required>

    <button type="submit" class="button">Réserver</button>
</form>