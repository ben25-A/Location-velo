<h1>Les <?= count($bikes) ?> vélos disponibles</h1>

<?php foreach ($bikes as $bike): ?>
    <article class="card">
        <?php if ($bike->getPhoto()): ?>
            <img src="img/bikes/<?= htmlspecialchars($bike->getPhoto()) ?>" alt="Photo du vélo" width="250">
        <?php endif; ?>

        <h2>Vélo n° <?= htmlspecialchars($bike->getRegistrationNumber()) ?></h2>
        <p>Disponible</p>

        <a class="button" href="?url=create&id=<?= $bike->getBikeId() ?>">Réserver</a>
    </article>
<?php endforeach; ?>