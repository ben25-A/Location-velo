<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\BikeRepository;
use App\Models\Reservation;
use App\Models\ReservationRepository;
use DateTime;

class ReservationController extends Controller
{
    public function create(int $id): void
    {
        if (!$this->isLoggedIn()) {
            $this->redirect('?url=login');
        }

        $bike = (new BikeRepository())->findById($id);

        if (!$bike || !$bike->getAvailability()) {
            $this->pageErreur();
            return;
        }

        render('user/reservation', [
            'title'  => 'Réserver un vélo',
            'bike'   => $bike,
            'action' => '?url=store',
        ]);
    }

    public function store(): void
    {
        if (!$this->isLoggedIn()) {
            $this->redirect('?url=login');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->pageErreur();
            return;
        }

        $bike = (new BikeRepository())->findById((int) ($_POST['bike_id'] ?? 0));

        if (!$bike || !$bike->getAvailability()) {
            $this->pageErreur();
            return;
        }

        $start = DateTime::createFromFormat('Y-m-d\TH:i', $_POST['start_date'] ?? '');
        $end   = DateTime::createFromFormat('Y-m-d\TH:i', $_POST['end_date'] ?? '');

        if (!$start || !$end) {
            $error = 'Les dates ne sont pas valides.';
        } elseif ($start < new DateTime()) {
            $error = 'La date de début est déjà passée.';
        } elseif ($end <= $start) {
            $error = 'La fin doit être après le début.';
        } else {
            $startSql = $start->format('Y-m-d H:i:00');
            $endSql   = $end->format('Y-m-d H:i:00');

            $repository = new ReservationRepository();

            if (!$repository->isBikeFree($bike->getBikeId(), $startSql, $endSql)) {
                $error = 'Ce vélo est déjà réservé à ces dates.';
            } else {
                $reservation = new Reservation();
                $reservation->setResNum(random_int(100000, 999999999));
                $reservation->setUserId($_SESSION['user']['id']);
                $reservation->setBikeId($bike->getBikeId());
                $reservation->setStartDate($startSql);
                $reservation->setEndDate($endSql);

                if ($repository->insert($reservation)) {
                    $this->redirect('?url=confirmation&id=' . $reservation->getResNum());
                }

                $error = 'Vous avez déjà une réservation pour ce vélo.';
            }
        }

        render('user/reservation', [
            'title'  => 'Réserver un vélo',
            'bike'   => $bike,
            'action' => '?url=store',
            'error'  => $error,
        ]);
    }

        public function reservations(): void
    {
        $this->requireAuth();

        $flash = $_SESSION['flash'] ?? null;
        $flashError = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash'], $_SESSION['flash_error']);

        render('Admin/reservations', [
            'title'        => 'Réservations en attente',
            'reservations' => (new ReservationRepository())->searchPending(),
            'flash'        => $flash,
            'flashError'   => $flashError,
        ]);
    }

    public function confirmation(int $num): void
    {
        if (!$this->isLoggedIn()) {
            $this->redirect('?url=login');
        }

        $reservation = (new ReservationRepository())->findByNum($num, $_SESSION['user']['id']);

        if (!$reservation) {
            $this->pageErreur();
            return;
        }

        $bike = (new BikeRepository())->findById($reservation->getBikeId());

        render('user/confirmation', [
            'title'       => 'Réservation enregistrée',
            'reservation' => $reservation,
            'bike'        => $bike,
        ]);
    }
}