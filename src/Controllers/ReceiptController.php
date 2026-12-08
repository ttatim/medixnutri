<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Models\Patient;
use App\Models\Receipt;

class ReceiptController
{
    public function index(): void
    {
        Auth::requireAuth();
        $receipts = Receipt::all();
        $user = Auth::user();
        require __DIR__ . '/../Views/receipts/index.php';
    }

    public function create(): void
    {
        Auth::requireAuth();
        $patients = Patient::all();
        $user = Auth::user();
        require __DIR__ . '/../Views/receipts/create.php';
    }

    public function store(): void
    {
        Auth::requireAuth();
        $patient = Patient::find((int) $_POST['patient_id']);
        if (!$patient) {
            header('Location: /receipts/create');
            exit;
        }
        $_POST['patient_name'] = $patient['full_name'];
        $_POST['patient_cpf'] = $patient['cpf'];
        $_POST['created_by'] = Auth::user()['id'];
        Receipt::create($_POST);
        header('Location: /receipts');
        exit;
    }
}
