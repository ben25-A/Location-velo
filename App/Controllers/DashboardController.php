<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\BikeRepository;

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
}