<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

class Patient
{
    public static function create(array $data): int
    {
        $pdo = Database::getInstance();
        $age = (new \DateTime())->diff(new \DateTime($data['birth_date']))->y;

        $stmt = $pdo->prepare('
            INSERT INTO patients (full_name, birth_date, age, cpf, cep, city, state, address, number, complement, phone, email)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ');
        $stmt->execute([
            $data['full_name'],
            $data['birth_date'],
            $age,
            $data['cpf'] ?? null,
            $data['cep'],
            $data['city'] ?? null,
            $data['state'] ?? null,
            $data['address'] ?? null,
            $data['number'] ?? null,
            $data['complement'] ?? null,
            $data['phone'] ?? null,
            $data['email'] ?? null,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function all(): array
    {
        $pdo = Database::getInstance();
        return $pdo->query('SELECT * FROM patients ORDER BY full_name')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM patients WHERE id = ?');
        $stmt->execute([$id]);
        $patient = $stmt->fetch();
        return $patient ?: null;
    }

    public static function update(int $id, array $data): bool
    {
        $pdo = Database::getInstance();
        $age = isset($data['birth_date']) ? (new \DateTime())->diff(new \DateTime($data['birth_date']))->y : null;

        $stmt = $pdo->prepare('
            UPDATE patients SET
                full_name = ?, birth_date = ?, age = COALESCE(?, age), cpf = ?,
                cep = ?, city = ?, state = ?, address = ?, number = ?, complement = ?, phone = ?, email = ?
            WHERE id = ?
        ');
        return $stmt->execute([
            $data['full_name'],
            $data['birth_date'],
            $age,
            $data['cpf'] ?? null,
            $data['cep'],
            $data['city'] ?? null,
            $data['state'] ?? null,
            $data['address'] ?? null,
            $data['number'] ?? null,
            $data['complement'] ?? null,
            $data['phone'] ?? null,
            $data['email'] ?? null,
            $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('DELETE FROM patients WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
