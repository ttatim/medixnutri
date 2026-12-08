<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

class Diet
{
    public static function create(array $data): int
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('
            INSERT INTO diets (patient_id, diet_date, foods, created_by)
            VALUES (?, NOW(), ?, ?)
        ');
        $stmt->execute([
            $data['patient_id'],
            $data['foods'],
            $data['created_by'] ?? null,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function byPatient(int $patientId): array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM diets WHERE patient_id = ? ORDER BY diet_date DESC');
        $stmt->execute([$patientId]);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('
            SELECT d.*, p.full_name as patient_name
            FROM diets d
            JOIN patients p ON d.patient_id = p.id
            WHERE d.id = ?
        ');
        $stmt->execute([$id]);
        $diet = $stmt->fetch();
        return $diet ?: null;
    }
}
