<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\BikeRepository;
use App\Models\ReservationRepository;

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        render('Admin/Dashboard', [
            'title' => 'Tableau de bord',
            'user'  => $_SESSION['user'],
            'flash' => $flash,
            'bikes' => (new BikeRepository())->findAll(),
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

    public function updateReservationStatus(): void
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->pageErreur();
            return;
        }

        $resNum = (int) ($_POST['res_num'] ?? 0);
        $action = $_POST['action'] ?? '';

        $repository = new ReservationRepository();
        $reservation = $repository->findPendingByNum($resNum);

        if ($reservation === null) {
            $_SESSION['flash_error'] = "Cette demande n'existe pas ou a déjà été traitée.";
            $this->redirect('?url=reservations');
        }

        if ($action === 'accept') {
            $isFree = $repository->isBikeFree(
                (int) $reservation['bike_id'],
                $reservation['start_date'],
                $reservation['end_date']
            );

            if (!$isFree) {
                $_SESSION['flash_error'] = "Impossible de valider la demande #$resNum : ce vélo est déjà réservé sur ces dates. Vous pouvez la refuser.";
                $this->redirect('?url=reservations');
            }

            $repository->updateStatus($resNum, 'accepted');
            $_SESSION['flash'] = "Réservation #$resNum validée.";
        } elseif ($action === 'reject') {
            $repository->updateStatus($resNum, 'rejected');
            $_SESSION['flash'] = "Réservation #$resNum refusée.";
        } else {
            $_SESSION['flash_error'] = 'Action invalide.';
        }

        $this->redirect('?url=reservations');
    }

        public function deleteReservation(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->pageErreur();
            return;
        }

        $resNum = (int) ($_POST['res_num'] ?? 0);

        if ((new ReservationRepository())->delete($resNum)) {
            $_SESSION['flash'] = "Réservation #$resNum supprimée.";
        } else {
            $_SESSION['flash_error'] = "Cette réservation n'existe pas.";
        }

                $this->redirect(($_POST['back'] ?? '') === 'all' ? '?url=all-reservations' : '?url=reservations');
    }

    public function allReservations(): void
    {
        $this->requireAdmin();

        $flash = $_SESSION['flash'] ?? null;
        $flashError = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash'], $_SESSION['flash_error']);

        render('Admin/all_reservations', [
            'title'        => 'Toutes les réservations',
            'reservations' => (new ReservationRepository())->findAllWithDetails(),
            'flash'        => $flash,
            'flashError'   => $flashError,
        ]);
    }
}