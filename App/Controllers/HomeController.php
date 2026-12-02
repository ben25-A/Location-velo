<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\BikeRepository;

class HomeController extends Controller
{
    public function index(): void
    {
        $bikes = (new BikeRepository())->findAvailable();

        render('user/home', [
            'title' => 'Accueil',
            'bikes' => $bikes,
        ]);
    }
}