<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

class Evolution
{
    public static function create(array $data): int
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('
            INSERT INTO evolutions (patient_id, evolution_date, notes, created_by)
            VALUES (?, NOW(), ?, ?)
        ');
        $stmt->execute([
            $data['patient_id'],
            $data['notes'],
            $data['created_by'] ?? null,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function byPatient(int $patientId): array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM evolutions WHERE patient_id = ? ORDER BY evolution_date DESC');
        $stmt->execute([$patientId]);
        return $stmt->fetchAll();
    }
}
