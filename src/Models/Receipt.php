<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

class Receipt
{
    public static function create(array $data): int
    {
        $pdo = Database::getInstance();
        $year = (int) date('Y', strtotime($data['payment_date']));

        $stmt = $pdo->prepare('
            INSERT INTO receipts (patient_id, patient_name, patient_cpf, amount, payment_date, attendance_year, description, created_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ');
        $stmt->execute([
            $data['patient_id'],
            $data['patient_name'],
            $data['patient_cpf'] ?? null,
            $data['amount'],
            $data['payment_date'],
            $year,
            $data['description'] ?? null,
            $data['created_by'] ?? null,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function byYear(int $year): array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM receipts WHERE attendance_year = ? ORDER BY payment_date DESC');
        $stmt->execute([$year]);
        return $stmt->fetchAll();
    }

    public static function all(): array
    {
        $pdo = Database::getInstance();
        return $pdo->query('SELECT * FROM receipts ORDER BY payment_date DESC')->fetchAll();
    }
}
