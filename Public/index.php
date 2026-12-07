<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../App/helpers/render.php';
require_once __DIR__ . '/../App/helpers/hydrate.php';

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\HomeController;
use App\Controllers\ReservationController;
use App\Controllers\BikeController;

date_default_timezone_set('Europe/Paris');
session_start();

$url = $_GET['url'] ?? 'index';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$homeController = new HomeController();
$reservationController = new ReservationController();
$authController = new AuthController();
$dashboardController = new DashboardController();
$bikeController= new BikeController();

match ($url) {
    'index'        => $homeController->index(),
    'create'       => $reservationController->create($id),
    'store'        => $reservationController->store(),
    'confirmation' => $reservationController->confirmation($id),
    'login'        => $authController->login(),
    'register'     => $authController->createAccount(),
    'logout'       => $authController->logout(),
    'dashboard'    => $dashboardController->index(),
    'bike-create'  => $bikeController->create(),
    'bike-store'   => $bikeController->store(),
    'reservations'        => $dashboardController->reservations(),
    'reservations-search' => $dashboardController->searchReservations(),
    'reservation-status'  => $dashboardController->updateReservationStatus(),
    default        => $homeController->pageErreur(),
};