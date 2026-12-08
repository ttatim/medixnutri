<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

class User
{
    public static function findByUsername(string $username): ?array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('
            INSERT INTO users (username, password, full_name, cep, city, state, address, number, complement, phone, role)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ');
        $stmt->execute([
            $data['username'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['full_name'],
            $data['cep'] ?? null,
            $data['city'] ?? null,
            $data['state'] ?? null,
            $data['address'] ?? null,
            $data['number'] ?? null,
            $data['complement'] ?? null,
            $data['phone'] ?? null,
            $data['role'],
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function all(): array
    {
        $pdo = Database::getInstance();
        return $pdo->query('SELECT id, username, full_name, role, active, phone FROM users ORDER BY full_name')->fetchAll();
    }

    public static function update(int $id, array $data): bool
    {
        $pdo = Database::getInstance();
        $fields = [];
        $values = [];

        foreach (['full_name', 'cep', 'city', 'state', 'address', 'number', 'complement', 'phone', 'role', 'active'] as $field) {
            if (isset($data[$field])) {
                $fields[] = "{$field} = ?";
                $values[] = $data[$field];
            }
        }

        if (!empty($data['password'])) {
            $fields[] = 'password = ?';
            $values[] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        if (empty($fields)) {
            return false;
        }

        $values[] = $id;
        $sql = 'UPDATE users SET ' . implode(', ', $fields) . ' WHERE id = ?';
        $stmt = $pdo->prepare($sql);
        return $stmt->execute($values);
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
