<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Models\User;

class AdminController
{
    public function users(): void
    {
        Auth::requireAdmin();
        $users = User::all();
        $user = Auth::user();
        require __DIR__ . '/../Views/admin/users.php';
    }

    public function createUser(): void
    {
        Auth::requireAdmin();
        $user = Auth::user();
        require __DIR__ . '/../Views/admin/create_user.php';
    }

    public function storeUser(): void
    {
        Auth::requireAdmin();
        User::create($_POST);
        header('Location: /admin/users');
        exit;
    }
}
