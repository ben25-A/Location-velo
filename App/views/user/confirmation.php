<h1>Demande enregistrée</h1>

<p>Votre numéro de réservation : <strong><?= $reservation->getResNum() ?></strong></p>
<p>Vélo n° <?= htmlspecialchars($bike->getRegistrationNumber()) ?></p>
<p>
    Du <?= date('d/m/Y H:i', strtotime($reservation->getStartDate())) ?>
    au <?= date('d/m/Y H:i', strtotime($reservation->getEndDate())) ?>
</p>
<p>Votre demande est en attente de validation.</p>