<h1>Réservations en attente</h1>

<p><a href="?url=dashboard">← Retour au tableau de bord</a></p>

<?php if (!empty($flash)): ?>
    <p class="form-success"><?= htmlspecialchars($flash) ?></p>
<?php endif; ?>

<?php if (!empty($flashError)): ?>
    <p class="form-error"><?= htmlspecialchars($flashError) ?></p>
<?php endif; ?>

<div class="search">
    <label for="search">Rechercher une demande</label>
    <input type="search" id="search" autocomplete="off"
        placeholder="N° de réservation, nom, immatriculation…">
</div>

<div class="table-wrapper">
    <table class="table">
        <thead>
            <tr>
                <th>N°</th>
                <th>Client</th>
                <th>Vélo</th>
                <th>Début</th>
                <th>Fin</th>
                <th>Demandée le</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="reservations-body">
            <?php require __DIR__ . '/_reservation_rows.php'; ?>
        </tbody>
    </table>
</div>

<script src="js/search.js"></script>