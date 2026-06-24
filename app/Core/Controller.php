<?php

namespace App\Core;

abstract class Controller
{
    protected function view(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = __DIR__ . '/../Views/pages/' . $view . '.php';
        require __DIR__ . '/../Views/layouts/app.php';
    }

    protected function requireRole(string $role): void
    {
        if (($_SESSION['role'] ?? '') !== $role) {
            Response::flash('warning', 'Please sign in to continue.');
            Response::redirect('/login');
        }
    }

    protected function currentId(): int
    {
        return (int) ($_SESSION['user_id'] ?? 0);
    }
}
