<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    public function createAccount(): void
    {
        if ($this->isLoggedIn()) {
            $this->redirect('?url=index');
        }

        $error = null;
        $values = [
            'firstName' => '',
            'lastName'  => '',
            'login'     => '',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $firstName = $_POST['firstName'] ?? null;
            $lastName  = $_POST['lastName'] ?? null;
            $login     = $_POST['login'] ?? null;
            $password  = $_POST['password'] ?? null;

            if (!is_string($firstName) || !is_string($lastName)
                || !is_string($login) || !is_string($password)) {
                $error = 'Veuillez remplir tous les champs.';
            } else {
                $firstName = trim($firstName);
                $lastName  = trim($lastName);
                $login     = trim($login);
                $values = [
                    'firstName' => $firstName,
                    'lastName'  => $lastName,
                    'login'     => $login,
                ];

                if ($firstName === '' || $lastName === '' || $login === '' || $password === '') {
                    $error = 'Veuillez remplir tous les champs.';
                } elseif (filter_var($login, FILTER_VALIDATE_INT, [
                    'options' => ['min_range' => 1, 'max_range' => 2147483647],
                ]) === false) {
                    $error = 'L’identifiant doit être un nombre entier positif.';
                } elseif (mb_strlen($firstName) > 255 || mb_strlen($lastName) > 255) {
                    $error = 'Le prénom et le nom ne doivent pas dépasser 255 caractères.';
                } else {
                    $users = new User();

                    if ($users->createClient(
                        $firstName,
                        $lastName,
                        $login,
                        password_hash($password, PASSWORD_DEFAULT)
                    )) {
                        $_SESSION['registration_success'] = 'Votre compte a été créé. Vous pouvez vous connecter.';
                        $this->redirect('?url=login');
                    }

                    $error = 'Cet identifiant est déjà utilisé.';
                }
            }
        }

        render('Admin/create_account', [
            'title'  => 'Créer un compte',
            'error'  => $error,
            'values' => $values,
        ]);
    }

    public function login(): void
    {
        if ($this->isLoggedIn()) {
            $this->redirect($_SESSION['user']['role'] === 'client' ? '?url=index' : '?url=dashboard');
        }

        $error = null;
        $success = $_SESSION['registration_success'] ?? null;
        unset($_SESSION['registration_success']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $loginInput = $_POST['login'] ?? '';
            $password   = $_POST['password'] ?? '';
            $login      = is_string($loginInput) ? trim($loginInput) : '';
            $password   = is_string($password) ? $password : '';

            $user = (new User())->findByLogin($login);
            $storedPassword = $user['password'] ?? null;
            $passwordInfo = is_string($storedPassword) ? password_get_info($storedPassword) : null;
            $passwordIsHashed = $passwordInfo !== null && $passwordInfo['algoName'] !== 'unknown';
            $passwordMatches = is_string($storedPassword)
                && $password !== ''
                && ($passwordIsHashed
                    ? password_verify($password, $storedPassword)
                    : hash_equals($storedPassword, $password));

            if ($user && $passwordMatches) {
                if (!$passwordIsHashed) {
                    (new User())->updatePasswordHash(
                        (int) $user['user_id'],
                        password_hash($password, PASSWORD_DEFAULT)
                    );
                }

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
            'title'   => 'Connexion',
            'error'   => $error,
            'success' => $success,
        ]);
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();

        $this->redirect('?url=login');
    }
}