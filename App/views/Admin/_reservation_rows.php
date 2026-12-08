<?php if (empty($reservations)): ?>
    <tr>
        <td colspan="7">Aucune réservation en attente.</td>
    </tr>
<?php else: ?>
    <?php foreach ($reservations as $r): ?>
        <tr>
            <td>#<?= (int) $r['res_num'] ?></td>
            <td><?= htmlspecialchars($r['firstname'] . ' ' . $r['lastname']) ?></td>
            <td><?= htmlspecialchars($r['registration_number']) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($r['start_date'])) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($r['end_date'])) ?></td>
            <td><?= date('d/m/Y', strtotime($r['res_date'])) ?></td>
            <td>
                <form class="actions" method="post" action="?url=reservation-status">
                    <input type="hidden" name="res_num" value="<?= (int) $r['res_num'] ?>">
                    <button type="submit" name="action" value="accept" class="button">Valider</button>
                    <button type="submit" name="action" value="reject" class="button button-danger"
                        onclick="return confirm('Refuser la demande #<?= (int) $r['res_num'] ?> ?')">Refuser</button>
                </form>
                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <form class="actions" method="post" action="?url=reservation-delete"
                        onsubmit="return confirm('Supprimer définitivement la demande #<?= (int) $r['res_num'] ?> ?')">
                        <input type="hidden" name="res_num" value="<?= (int) $r['res_num'] ?>">
                        <button type="submit" class="button button-danger">Supprimer</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
<?php endif; ?>