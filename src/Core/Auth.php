<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\User;

class Auth
{
    public static function login(string $username, string $password): bool
    {
        $user = User::findByUsername($username);

        if ($user && password_verify($password, $user['password']) && $user['active']) {
            Session::set('user_id', $user['id']);
            Session::set('username', $user['username']);
            Session::set('full_name', $user['full_name']);
            Session::set('role', $user['role']);
            return true;
        }

        return false;
    }

    public static function logout(): void
    {
        Session::destroy();
    }

    public static function check(): bool
    {
        return Session::has('user_id');
    }

    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }

        return [
            'id' => Session::get('user_id'),
            'username' => Session::get('username'),
            'full_name' => Session::get('full_name'),
            'role' => Session::get('role'),
        ];
    }

    public static function isAdmin(): bool
    {
        return self::check() && Session::get('role') === 'administrador';
    }

    public static function requireAuth(): void
    {
        if (!self::check()) {
            header('Location: /login');
            exit;
        }
    }

    public static function requireAdmin(): void
    {
        self::requireAuth();
        if (!self::isAdmin()) {
            header('Location: /dashboard');
            exit;
        }
    }
}
