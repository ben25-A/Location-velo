<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class UserController extends Controller
{
    // Liste des comptes + formulaire de création
    public function index(): void
    {
        $this->requireAuth();

        $this->showPage(null, [
            'firstname' => '',
            'lastname'  => '',
            'login'     => '',
            'role'      => 'employee',
        ]);
    }

    // Traite le formulaire de création
    public function store(): void
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->pageErreur();
            return;
        }

        $values = [
            'firstname' => trim($_POST['firstname'] ?? ''),
            'lastname'  => trim($_POST['lastname'] ?? ''),
            'login'     => trim($_POST['login'] ?? ''),
            'role'      => $_POST['role'] ?? '',
        ];
        $password = $_POST['password'] ?? '';

        if ($values['firstname'] === '' || $values['lastname'] === ''
            || $values['login'] === '' || $password === '') {
            $error = 'Veuillez remplir tous les champs.';
        } elseif (filter_var($values['login'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 2147483647],
        ]) === false) {
            $error = "L'identifiant doit être un nombre entier positif.";
        } elseif (!in_array($values['role'], $this->allowedRoles(), true)) {
            $error = 'Rôle non autorisé.';
        } else {
            $created = (new User())->create(
                $values['firstname'],
                $values['lastname'],
                $values['login'],
                password_hash($password, PASSWORD_DEFAULT),
                $values['role']
            );

            if ($created) {
                $_SESSION['flash'] = 'Le compte a bien été créé.';
                $this->redirect('?url=users');
            }

            $error = 'Cet identifiant est déjà utilisé.';
        }

        $this->showPage($error, $values);
    }

    // Supprime un compte (admin seulement)
    public function delete(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->pageErreur();
            return;
        }

        $userId = (int) ($_POST['user_id'] ?? 0);

        if ($userId === (int) $_SESSION['user']['id']) {
            $_SESSION['flash_error'] = 'Vous ne pouvez pas supprimer votre propre compte.';
        } elseif ((new User())->delete($userId)) {
            $_SESSION['flash'] = 'Le compte et ses réservations ont été supprimés.';
        } else {
            $_SESSION['flash_error'] = "Ce compte n'existe pas.";
        }

        $this->redirect('?url=users');
    }

    // Seul l'admin peut créer un autre admin
    private function allowedRoles(): array
    {
        $roles = ['employee', 'client'];

        if ($_SESSION['user']['role'] === 'admin') {
            $roles[] = 'admin';
        }

        return $roles;
    }

    private function showPage(?string $error, array $values): void
    {
        $flash = $_SESSION['flash'] ?? null;
        $flashError = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash'], $_SESSION['flash_error']);

        render('Admin/users', [
            'title'      => 'Comptes utilisateurs',
            'users'      => (new User())->findAll(),
            'roles'      => $this->allowedRoles(),
            'values'     => $values,
            'error'      => $error,
            'flash'      => $flash,
            'flashError' => $flashError,
        ]);
    }
}