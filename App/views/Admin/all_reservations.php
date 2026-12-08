<h1>Toutes les réservations</h1>

<p><a href="?url=dashboard">← Retour au tableau de bord</a></p>

<?php if (!empty($flash)): ?>
    <p class="form-success"><?= htmlspecialchars($flash) ?></p>
<?php endif; ?>

<?php if (!empty($flashError)): ?>
    <p class="form-error"><?= htmlspecialchars($flashError) ?></p>
<?php endif; ?>

<?php
$statusLabels = [
    'pending'  => 'En attente',
    'accepted' => 'Validée',
    'rejected' => 'Refusée',
];
?>

<?php if (empty($reservations)): ?>
    <p>Aucune réservation.</p>
<?php else: ?>
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Client</th>
                    <th>Vélo</th>
                    <th>Début</th>
                    <th>Fin</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reservations as $r): ?>
                    <tr>
                        <td>#<?= (int) $r['res_num'] ?></td>
                        <td><?= htmlspecialchars($r['firstname'] . ' ' . $r['lastname']) ?></td>
                        <td><?= htmlspecialchars($r['registration_number']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($r['start_date'])) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($r['end_date'])) ?></td>
                        <td><?= $statusLabels[$r['status']] ?? htmlspecialchars($r['status']) ?></td>
                        <td>
                            <form method="post" action="?url=reservation-delete"
                                onsubmit="return confirm('Supprimer définitivement la réservation #<?= (int) $r['res_num'] ?> ?')">
                                <input type="hidden" name="res_num" value="<?= (int) $r['res_num'] ?>">
                                <input type="hidden" name="back" value="all">
                                <button type="submit" class="button button-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>