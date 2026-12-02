<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    public function login(): void
    {
        if ($this->isLoggedIn()) {
            $this->redirect($_SESSION['user']['role'] === 'client' ? '?url=index' : '?url=dashboard');
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $login    = trim($_POST['login'] ?? '');
            $password = $_POST['password'] ?? '';

            $user = (new User())->findByLogin($login);

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);

                $_SESSION['user'] = [
                    'id'        => $user['user_id'],
                    'firstname' => $user['firstname'],  
                    'lastname'  => $user['lastname'],
                    'role'      => $user['role'],
                ];

                $this->redirect($_SESSION['user']['role'] === 'client' ? '?url=index' : '?url=dashboard');
            }

            $error = 'Identifiant ou mot de passe incorrect.';
        }

        render('Admin/login', [
        'title' => 'Connexion',
        'error' => $error,
]);
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();

        $this->redirect('?url=login');
    }
}