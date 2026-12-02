<?php

namespace App\Controllers;

use App\Core\Controller;

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        render('Admin/Dashboard', [
        'title' => 'Tableau de bord',
        'user'  => $_SESSION['user'],
]);
    }
}