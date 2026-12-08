<?php

namespace App\Core;

class Controller
{

    protected function redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }

    public function pageErreur(): void
    {
        http_response_code(404);
        render('errors/404', ['title' => 'Page non trouvée']);
    }

    protected function isLoggedIn(): bool
    {
        return isset($_SESSION['user']);
    }

    protected function requireAuth(): void
    {
        if (!$this->isLoggedIn()
            || !in_array($_SESSION['user']['role'], ['admin', 'employee'], true)) {
            $this->redirect('?url=login');
        }
    }

    protected function requireAdmin(): void
    {
        $this->requireAuth();

        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            http_response_code(403);
            exit('Accès refusé : réservé à l\'administrateur.');
        }
    }
}