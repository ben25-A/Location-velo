<h1>Tableau de bord</h1>

<?php if (!empty($flash)): ?>
    <p class="form-success"><?= htmlspecialchars($flash) ?></p>
<?php endif; ?>

<p>
    Bonjour <?= htmlspecialchars($user['firstname']) ?>
    (<?= htmlspecialchars($user['role']) ?>)
</p>

<nav>
    <a class="button" href="?url=bike-create">Enregistrer un vélo</a>
    <a class="button" href="?url=reservations">Réservations en attente</a>
    <a class="button" href="?url=users">Comptes utilisateurs</a>
    <?php if ($user['role'] === 'admin'): ?>
        <a class="button" href="?url=all-reservations">Toutes les réservations</a>
    <?php endif; ?>
</nav>

<h2>Vélos enregistrés (<?= count($bikes) ?>)</h2>

<?php if (empty($bikes)): ?>
    <p>Aucun vélo enregistré pour le moment.</p>
<?php else: ?>
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Photo</th>
                    <th>Immatriculation</th>
                    <th>Disponibilité</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bikes as $bike): ?>
                    <tr>
                        <td><?= $bike->getBikeId() ?></td>
                        <td>
                            <?php if ($bike->getPhoto()): ?>
                                <img src="img/bikes/<?= htmlspecialchars($bike->getPhoto()) ?>"
                                    alt="Photo du vélo <?= htmlspecialchars($bike->getRegistrationNumber()) ?>"
                                    width="80">
                            <?php else: ?>
                                <span>Pas de photo</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($bike->getRegistrationNumber()) ?></td>
                        <td><?= $bike->getAvailability() ? 'Disponible' : 'Indisponible' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>